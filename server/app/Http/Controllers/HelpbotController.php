<?php

namespace App\Http\Controllers;

use App\Services\Support\HelpbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * POST /support/helpbot (contract: docs/data-contract.md "Support chatbot").
 * The conversation history lives in the session, so the browser only sends the new message.
 */
class HelpbotController extends Controller
{
    public function __invoke(Request $request, HelpbotService $helpbot): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:'.HelpbotService::MAX_LENGTH],
            'conversation_id' => ['nullable', 'string', 'max:64'],
        ]);

        $message = trim($data['message']);
        $conversationId = $data['conversation_id'] ?? 'default';

        // A new conversation id (the widget's "Start over") forgets the earlier turns.
        $stored = $request->session()->get('helpbot', []);
        $history = ($stored['id'] ?? null) === $conversationId ? ($stored['turns'] ?? []) : [];

        $result = $helpbot->reply($message, $history);

        $history[] = ['role' => 'user', 'content' => $message];
        $history[] = ['role' => 'assistant', 'content' => $result['reply']];
        $request->session()->put('helpbot', ['id' => $conversationId, 'turns' => array_slice($history, -6)]);

        return response()->json([
            'reply' => $result['reply'],
            'actions' => $result['actions'],
            'handoff' => $result['handoff'],
        ]);
    }
}
