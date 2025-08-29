<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ClientTabModel; 
use App\Models\Reservationtabmodel;
use App\Models\Chambretabmodel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
class nc extends Controller
{
    public function acceuille(){
        return view('site');
    }
    public function afficher()
{
    $liste = DB::select("select chambre.type as type
    ,chambre.id as id
    ,max(reservation.date_de_checkout)
    as date_de_checkout,chambre.prix as prix ,chambre.nembre_de_perssone as numero
    from chambre left join reservation on chambre.id=reservation.id_chambre 
    group by chambre.type,chambre.id,chambre.prix,chambre.nembre_de_perssone
    order by id asc
    ");
return view('form_reservation', ['liste' => $liste]);
}
    public function enregistrer(){
        return view('vu');
    }
    public function sauvgarder(Request $request)
{
    
    $validate = $request->validate([
        "nom" => "required|string|max:255",
        "prenom" => "required|string|max:255",
        "mail" => "required|email",
        "password" => "required|string|min:8|confirmed",
        "telephone" => "required|numeric",
    ]);
    $validate['password']=bcrypt($validate['password']);
    ClientTabModel::create($validate);
    return redirect()->route('reservation');
    }
public function reserver(request $request){
        $valid=$request->validate([
            'date_de_reservation' => 'required|date',
            'date_de_checkout' => 'required|date',
            'type_chambre' => 'required|string',
        ]);
        $type_chambre=$valid['type_chambre'];
        $id_chambre=Chambretabmodel::where(column: 'type', operator: $type_chambre)->value(column: "id");
        $reservation_existante=DB::selectOne("
            SELECT 1
            FROM reservation
            WHERE id_chambre = ?
            AND (
                (date_de_reservation < ? AND date_de_checkout > ?)
            )
        ", [$id_chambre, $valid['date_de_checkout'], $valid['date_de_reservation']]);
if (Carbon::parse($valid['date_de_checkout'])->lt(Carbon::today()) || carbon::parse($valid['date_de_reservation'])->lt(Carbon::today())||carbon::parse($valid['date_de_reservation'])->gt(Carbon::parse($valid['date_de_checkout']))||(!$id_chambre)||$reservation_existante)
{
            return view('echec');
}
    else{
        $date_de_checkout=strtotime(datetime: $valid['date_de_checkout']);
        $date_de_reservation=strtotime(datetime: $valid['date_de_reservation']);
        $la_duree_du_sejour=floor(num: ($date_de_checkout - $date_de_reservation) / (24 * 60 * 60));
        $reservation_data = [
            "date_de_checkout" => $valid['date_de_checkout'],
            "date_de_reservation" => $valid['date_de_reservation'],
            "la_duree_du_sejour" => $la_duree_du_sejour,
            'id_client' => session(key: 'id_client'),
            'id_chambre' => $id_chambre,
        ];
        Reservationtabmodel::create($reservation_data);
        return redirect('/success');
    }
}
    public function authentification(Request $request) {
        $data = $request->validate([
            'mail' => 'required|email',
            'password' => 'required|min:8',
        ]);
        $client=ClientTabModel::where('mail', $data['mail'])->first();
        if ($client && Hash::check($data['password'], $client->password)) {
            session(['id_client' => $client->id]);
            return redirect()->route(route: 'reservation');
        }
        return view(view: 'connexionm', data: ['message' => 'Email ou mot de passe incorrect.']);
}
}