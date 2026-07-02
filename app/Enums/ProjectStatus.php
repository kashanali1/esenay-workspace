<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Planning = 'Planning';

    case Pending = 'Pending';

    case Development = 'Development';

    case Testing = 'Testing';

    case WaitingClient = 'Waiting Client';

    case Completed = 'Completed';

    case Cancelled = 'Cancelled';
}