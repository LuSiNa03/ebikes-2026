<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bike;
use App\Models\Rental;
use App\Models\User;

class ApiController extends Controller
{
    // ── PUBLIC ──────────────────────────────────────────────

    /**
     * GET /api/bikes
     * Daftar semua sepeda yang tersedia
     */
    public function getBikes(Request $request)
    {
        $bikes = Bike::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%$s%")->orWhere('brand', 'like', "%$s%"))
            ->select('id', 'name', 'brand', 'status', 'battery_level', 'price_per_minute', 'location', 'image')
            ->orderBy('name')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar sepeda berhasil diambil',
            'data'    => $bikes,
        ]);
    }

    /**
     * GET /api/bikes/{id}
     * Detail satu sepeda
     */
    public function getBikeDetail($id)
    {
        $bike = Bike::with('reviews.user:id,name')->find($id);

        if (!$bike) {
            return response()->json(['success' => false, 'message' => 'Sepeda tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $bike,
        ]);
    }

    /**
     * POST /api/auth/login
     * Login dan dapatkan token Sanctum
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!\Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['success' => false, 'message' => 'Email atau password salah'], 401);
        }

        $user = \Auth::user();

        if ($user->is_banned) {
            \Auth::logout();
            return response()->json(['success' => false, 'message' => 'Akun Anda telah diblokir'], 403);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data'    => [
                'token' => $token,
                'user'  => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'role'  => $user->getRoleNames()->first(),
                ],
            ],
        ]);
    }

    /**
     * POST /api/auth/logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['success' => true, 'message' => 'Logout berhasil']);
    }

    // ── PROTECTED (auth:sanctum) ────────────────────────────

    /**
     * GET /api/me
     * Profil pengguna yang sedang login
     */
    public function me(Request $request)
    {
        $user = $request->user()->load('roles:name');
        return response()->json([
            'success' => true,
            'data'    => [
                'id'           => $user->id,
                'name'         => $user->name,
                'email'        => $user->email,
                'bio'          => $user->bio,
                'social_link'  => $user->social_link,
                'role'         => $user->getRoleNames()->first(),
                'is_banned'    => $user->is_banned,
                'rating'       => $user->rating,
            ],
        ]);
    }

    /**
     * GET /api/rentals
     * Riwayat penyewaan milik user yang login
     */
    public function getRentals(Request $request)
    {
        $rentals = $request->user()
            ->rentals()
            ->with('bike:id,name,brand,image')
            ->orderByDesc('created_at')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat penyewaan berhasil diambil',
            'data'    => $rentals,
        ]);
    }

    /**
     * GET /api/rentals/active
     * Penyewaan aktif user yang login
     */
    public function getActiveRentals(Request $request)
    {
        $rentals = $request->user()
            ->rentals()
            ->where('status', 'active')
            ->with('bike:id,name,brand,image')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $rentals,
        ]);
    }

    /**
     * GET /api/users  [Super Admin only]
     */
    public function getUsers(Request $request)
    {
        if (!$request->user()->hasRole('super_admin')) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $users = User::with('roles:name')
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'super_admin'))
            ->select('id', 'name', 'email', 'is_banned', 'rating', 'created_at')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data'    => $users,
        ]);
    }
}
