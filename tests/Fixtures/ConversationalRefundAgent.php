<?php

namespace Gtapps\LaravelAgentic\Tests\Fixtures;

use Gtapps\LaravelAgentic\Facades\Agentic;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;

class ConversationalRefundAgent implements Agent, Conversational, HasTools
{
    use Promptable, RemembersConversations;

    public function instructions(): string
    {
        return 'Refund invoices.';
    }

    public function tools(): iterable
    {
        return Agentic::tools(['refund-invoice']);
    }
}
