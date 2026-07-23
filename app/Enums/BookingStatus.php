<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case WaitingPayment = 'waiting_payment';
    case WaitingVerification = 'waiting_verification';
    case Paid = 'paid';
    case TicketGenerated = 'ticket_generated';
    case Hiking = 'hiking';
    case Completed = 'completed';
    case CheckedIn = 'checked_in';
    case Finished = 'finished';
    case Cancelled = 'cancelled';
}
