<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\ContactModele;

class ContactController extends Controller
{
    public function layout()
    {
        return view('layout');
    }
    public function index()
    {
        $contacts = ContactModele::select('id', 'nom', 'prenom')->get();
        
        return view('index', compact('contacts'));
    }
    
    public function show($id){
        {

            $contact = ContactModele::findOrFail($id); 
             return view('show', compact('contact'));
        }
    }

    
    public function create()
    {
        return view('ajout');
    }

    public function store(Request $request)
    {
        $newContact = new ContactModele;
        $newContact->nom = $request->name;
        $newContact->prenom = $request->prenom;
        $newContact->email = $request->email;
        $newContact->telephone = $request->phone;
        $newContact->save();
    
        return redirect()->route('index')->with('success', "Le contact a été enregistré avec succès.");
    }
    
    
    



    public function destroy($id)
    {
        $contact = ContactModele::findOrFail($id);
        $contact->delete();

        return redirect()->route('index')->with('success', "Le contact a été supprimé avec succès.");
    }




    public function update(Request $request, $id)
    {
       
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
        ]);
        $contact = ContactModele::findOrFail($id);
    
        $contact->nom = $request->nom;
        $contact->prenom = $request->prenom;
        $contact->email = $request->email;
        $contact->telephone = $request->phone;
      
        $contact->save();
    
        return redirect()->route('index')->with('success', "Le contact a été modifié avec succès.");
    }
    

public function edit($id)
{
    $contact = ContactModele::findOrFail($id);
    return view('modifier', compact('contact'));
}


}
