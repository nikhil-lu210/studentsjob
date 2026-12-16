<?php

namespace App\Enums;

enum ComplianceDecisionContext: string
{
    case View = 'view';
    case Apply = 'apply';
    case Offer = 'offer';
    case OfferAccept = 'offer_accept';
}
