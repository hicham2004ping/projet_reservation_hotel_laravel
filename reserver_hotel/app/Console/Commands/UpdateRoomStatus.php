<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\chambretabmodel;
use App\Models\reservationtabmodel;
use Carbon\Carbon;

class UpdateRoomStatus extends Command
{
    protected $signature = 'update:room-status';
    protected $description = 'Met à jour l \'état des chambres après que la date de checkout est dépassée';
    public function __construct()
    {
        parent::__construct();
    }
    public function handle()
    {
    $chambres = chambretabmodel::where('etat', 'indisponible')->get();
        foreach ($chambres as $chambre) {
            $reservation = reservationtabmodel::where('id_chambre', $chambre->id)
                ->first();

            if ($reservation && Carbon::parse($reservation->date_de_checkout)->lt(Carbon::today())) {
                $chambre->update(['etat' => 'disponible']);
                $this->info(string: "La chambre {$chambre->id} est maintenant disponible.");
            }
        }
        $this->info('rien pour mettre a jour.');
    }
}