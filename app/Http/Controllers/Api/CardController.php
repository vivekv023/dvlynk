<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\CardView;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * @OA\Tag(
 *      name="Cards",
 *      description="Digital Card management endpoints"
 * )
 */
class CardController extends Controller
{
    /**
     * @OA\Get(
     *      path="/cards",
     *      operationId="listCards",
     *      tags={"Cards"},
     *      summary="List user's cards",
     *      description="Returns a list of all cards for the authenticated user",
     *      security={"sanctum": {}},
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation"
     *      )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $cards = $request->user()->cards()->with(['socialLinks', 'services', 'portfolios'])->get();
        return response()->json($cards);
    }

    /**
     * @OA\Post(
     *      path="/cards",
     *      operationId="createCard",
     *      tags={"Cards"},
     *      summary="Create a new card",
     *      description="Creates a new digital card for the authenticated user",
     *      security={"sanctum": {}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="first_name", type="string", example="John"),
     *              @OA\Property(property="last_name", type="string", example="Doe"),
     *              @OA\Property(property="designation", type="string", example="Developer"),
     *              @OA\Property(property="company_name", type="string", example="Tech Corp"),
     *              @OA\Property(property="email", type="string", example="john@example.com"),
     *              @OA\Property(property="phone", type="string", example="1234567890")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Card created successfully"
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation error"
     *      )
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'theme' => 'nullable|string|max:50',
            'template' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'is_public' => 'boolean',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = Str::slug($validated['first_name'] . '-' . $validated['last_name'] . '-' . Str::random(5));

        $card = Card::create($validated);

        return response()->json($card, 201);
    }

    /**
     * @OA\Get(
     *      path="/cards/{card}",
     *      operationId="showCard",
     *      tags={"Cards"},
     *      summary="Get a specific card",
     *      description="Returns card details with all relationships",
     *      security={"sanctum": {}},
     *      @OA\Parameter(
     *          name="card",
     *          in="path",
     *          required=true,
     *          description="Card ID",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Card details"
     *      ),
     *      @OA\Response(
     *          response=403,
     *          description="Unauthorized"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Card not found"
     *      )
     * )
     */
    public function show(Request $request, Card $card): JsonResponse
    {
        if ($card->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $card->load(['socialLinks', 'services', 'portfolios', 'leads', 'views']);

        return response()->json($card);
    }

    /**
     * @OA\Put(
     *      path="/cards/{card}",
     *      operationId="updateCard",
     *      tags={"Cards"},
     *      summary="Update a card",
     *      description="Updates an existing digital card",
     *      security={"sanctum": {}},
     *      @OA\Parameter(
     *          name="card",
     *          in="path",
     *          required=true,
     *          description="Card ID",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="first_name", type="string", example="John"),
     *              @OA\Property(property="designation", type="string", example="Senior Developer")
     *          )
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Card updated successfully"
     *      ),
     *      @OA\Response(
     *          response=403,
     *          description="Unauthorized"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Card not found"
     *      )
     * )
     */
    public function update(Request $request, Card $card): JsonResponse
    {
        if ($card->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'first_name' => 'string|max:255',
            'last_name' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'theme' => 'nullable|string|max:50',
            'template' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'is_public' => 'boolean',
        ]);

        $card->update($validated);

        return response()->json($card);
    }

    /**
     * @OA\Delete(
     *      path="/cards/{card}",
     *      operationId="deleteCard",
     *      tags={"Cards"},
     *      summary="Delete a card",
     *      description="Deletes an existing digital card",
     *      security={"sanctum": {}},
     *      @OA\Parameter(
     *          name="card",
     *          in="path",
     *          required=true,
     *          description="Card ID",
     *          @OA\Schema(type="integer")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Card deleted successfully"
     *      ),
     *      @OA\Response(
     *          response=403,
     *          description="Unauthorized"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Card not found"
     *      )
     * )
     */
    public function destroy(Request $request, Card $card): JsonResponse
    {
        if ($card->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $card->delete();

        return response()->json(['message' => 'Card deleted']);
    }

    /**
     * @OA\Get(
     *      path="/cards/public/{slug}",
     *      operationId="showPublicCard",
     *      tags={"Cards"},
     *      summary="Get public card by slug",
     *      description="Returns public card details without authentication",
     *      @OA\Parameter(
     *          name="slug",
     *          in="path",
     *          required=true,
     *          description="Card slug",
     *          @OA\Schema(type="string")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Card details"
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Card not found"
     *      )
     * )
     */
    public function publicShow(string $slug): JsonResponse
    {
        $card = Card::where('slug', $slug)
            ->where('is_active', true)
            ->where('is_public', true)
            ->with(['socialLinks', 'services', 'portfolios', 'user'])
            ->firstOrFail();

        $card->incrementViews();

        CardView::create([
            'card_id' => $card->id,
            'type' => 'view',
            'source' => 'api',
        ]);

        return response()->json($card);
    }
}
