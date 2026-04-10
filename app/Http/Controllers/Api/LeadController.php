<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *      name="Leads",
 *      description="Lead management endpoints"
 * )
 */
class LeadController extends Controller
{
    /**
     * @OA\Get(
     *      path="/leads",
     *      operationId="listLeads",
     *      tags={"Leads"},
     *      summary="List all leads",
     *      description="Returns paginated list of leads for authenticated user's cards",
     *      security={"sanctum": {}},
     *      @OA\Parameter(
     *          name="page",
     *          in="query",
     *          @OA\Schema(type="integer", default=1)
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation"
     *      )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $leads = Lead::whereHas('card', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->with('card')->latest()->paginate(20);

        return response()->json($leads);
    }

    /**
     * @OA\Post(
     *      path="/cards/{slug}/leads",
     *      operationId="createLead",
     *      tags={"Leads"},
     *      summary="Submit a lead for a card",
     *      description="Allows visitors to submit their contact information as a lead",
     *      @OA\Parameter(
     *          name="slug",
     *          in="path",
     *          required=true,
     *          description="Card slug",
     *          @OA\Schema(type="string")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"name", "email"},
     *              @OA\Property(property="name", type="string", example="John Doe"),
     *              @OA\Property(property="email", type="string", example="john@example.com"),
     *              @OA\Property(property="phone", type="string", example="1234567890"),
     *              @OA\Property(property="message", type="string", example="Interested in your services")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Lead created successfully"
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation error"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Card not found"
     *      )
     * )
     */
    public function store(Request $request, string $slug): JsonResponse
    {
        $card = Card::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:1000',
        ]);

        $validated['card_id'] = $card->id;
        $validated['source'] = 'api';
        $validated['ip_address'] = $request->ip();
        $validated['status'] = 'new';

        $lead = Lead::create($validated);

        return response()->json($lead, 201);
    }

    /**
     * @OA\Put(
     *      path="/leads/{lead}",
     *      operationId="updateLead",
     *      tags={"Leads"},
     *      summary="Update a lead status",
     *      description="Updates the status of an existing lead",
     *      security={"sanctum": {}},
     *      @OA\Parameter(
     *          name="lead",
     *          in="path",
     *          required=true,
     *          description="Lead ID",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"status"},
     *              @OA\Property(property="status", type="string", enum={"new", "contacted", "converted", "lost"}, example="contacted")
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Lead updated successfully"
     *      ),
     *      @OA\Response(
     *          response=403,
     *          description="Unauthorized"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Lead not found"
     *      )
     * )
     */
    public function update(Request $request, Lead $lead): JsonResponse
    {
        $card = $lead->card;
        if ($card->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:new,contacted,converted,lost',
        ]);

        $lead->update($validated);

        return response()->json($lead);
    }
}
