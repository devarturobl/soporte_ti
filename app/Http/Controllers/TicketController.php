<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\ProblemType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TicketController extends Controller
{
    public function create()
    {
        $problemTypes = ProblemType::all();
        return view('tickets.create', compact('problemTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'problem_type_id' => 'required|exists:problem_types,id',
            'description' => 'required|min:10',
            'priority' => 'required'
        ]);

        Ticket::create([
            'user_id' => Auth::id(),
            'problem_type_id' => $request->problem_type_id,
            'description' => $request->description,
            'priority' => $request->priority
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Ticket creado correctamente');
    }
}
