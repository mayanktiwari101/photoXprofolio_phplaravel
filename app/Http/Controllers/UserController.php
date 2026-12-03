<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        $users = User::query()
            ->when(Request::input("search"), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where("name", "like", "%{$search}%")->orWhere(
                        "email",
                        "like",
                        "%{$search}%"
                    );
                });
            })
            ->when(Request::input("role"), function ($query, $role) {
                if ($role === "owner") {
                    $query->where("owner", true);
                } elseif ($role === "user") {
                    $query->where("owner", false);
                }
            })
            ->when(Request::input("trashed"), function ($query, $trashed) {
                if ($trashed === "with") {
                    $query->withTrashed();
                } elseif ($trashed === "only") {
                    $query->onlyTrashed();
                }
            })
            ->get();

        return Inertia::render("Users/Index", [
            "filters" => Request::all("search", "role", "trashed"),
            "users" => $users,
        ]);
    }
}
