<?php

namespace App\Support\Surgicare\Patient;

enum UnderstandingCheckPhase: string
{
    case PreOperative = 'pre_operative';
    case PostOperative = 'post_operative';
}
