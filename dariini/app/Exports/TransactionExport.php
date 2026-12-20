<?php

namespace App\Exports;

use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\DetailTransaction;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TransactionExport implements FromView
{
    protected $from, $to, $kasir, $memberships, $sewa;

    function __construct($from, $to, $kasir, $memberships, $sewa)
    {
        $this->from = $from;
        $this->to = $to;
        $this->kasir = $kasir;
        $this->memberships = $memberships;
        $this->sewa = $sewa;
    }

    public function view(): View
    {
        $tickets = Ticket::get();
        $ticketTransactions = Transaction::query()
            ->where('is_active', 1)
            ->where('transaction_type', 'ticket')
            ->whereBetween('created_at', [$this->from, $this->to]);

        if ($this->kasir && $this->kasir !== 'all') {
            $ticketTransactions->where('user_id', $this->kasir);
        }

        $ticketIds = DetailTransaction::query()
            ->whereIn('transaction_id', $ticketTransactions->pluck('id'))
            ->distinct()
            ->pluck('ticket_id')
            ->map(fn ($id) => (int) $id)
            ->filter();
        $existingTicketIds = $tickets->pluck('id')->map(fn ($id) => (int) $id);

        foreach ($ticketIds->diff($existingTicketIds) as $ticketId) {
            $tickets->push(new Ticket([
                'id' => $ticketId,
                'name' => 'Ticket #' . $ticketId . ' (sudah dihapus)',
                'harga' => 0,
                'ppn' => 0,
                'use_ppn' => 0,
            ]));
        }

        return view('report.transaction-export', [
            'tickets' => $tickets,
            'memberships' => $this->memberships,
            'sewa' => $this->sewa,
            'from' => $this->from,
            'to' => $this->to,
            'kasir' => $this->kasir,
        ]);
    }
}
