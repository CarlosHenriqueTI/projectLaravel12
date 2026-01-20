<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Mail\UserPdfMail;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function index(Request $request)
    {
        // $users = User::orderByDesc('id')->paginate(10);
        // return view('users.index', ['users' => $users]);

        $users = User::when(
            $request->filled('name'),
            fn ($query) => 
                $query->whereLike('name', '%' . $request->name . '%'),
            fn ($query) => $query // default: do nothing if 'name' is not filled
        )
        ->when(
            $request->filled('email'),
            fn ($query) => 
                $query->whereLike('email', '%' . $request->email . '%'),
            fn ($query) => $query // default: do nothing if 'email' is not filled
        )
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();

        return view('users.index', ['users' => $users, 'name' => $request->name]);
    }

    public function show(User $user)
    {
        return view('users.show', ['user' => $user]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(UserRequest $request)
    {
        // dd($request);

        try {

            $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            ]);

            return redirect()->route('user.show', ['user' => $user->id])->with('success', 'Usuário criado com sucesso!');

        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erro ao criar usuário');
        }
    }

    public function edit(User $user)
    {
        return view('users.edit', ['user' => $user]);
    }

    public function update(UserRequest $request, User $user)
    {
        try {

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            return redirect()->route('user.show', ['user' => $user->id])->with('success', 'Usuário atualizado com sucesso!');

        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erro ao atualizar usuário');
        }
    }

    public function passwordEdit(User $user)
    {
        return view('users.password', compact('user'));
    }

    public function passwordUpdate(UserRequest $request, User $user)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()
            ->route('user.show', $user)
            ->with('success', 'Senha atualizada com sucesso!');
    }

    public function destroy(User $user)
    {
        try {
            $user->forceDelete();
            return redirect()->route('user.index')->with('success', 'Usuário deletado com sucesso!');
        } catch (Exception $e) {
            return redirect()->route('user.index')->with('error', 'Erro ao deletar usuário');
        }
    }

    public function generatePdf(User $user)
    {
        try {
        $pdf = Pdf::loadView('users.generate-pdf', ['user' => $user])->setPaper('a4', 'portrait');
        $pdfPath = storage_path('app/public/view_user_' . $user->id . '.pdf');
        $pdf->save($pdfPath);

        Mail::to($user->email)->send(new UserPdfMail($pdfPath, $user));

        if(file_exists($pdfPath)){
            unlink($pdfPath);
        }
        return redirect()->route('user.show', ['user' => $user->id])->with('success', 'PDF enviado por email com sucesso!');
    }
    catch (Exception $e) {
        return redirect()->route('user.show', ['user' => $user->id])->with('error', 'Erro ao enviar PDF por email!');
    }
    }
}
