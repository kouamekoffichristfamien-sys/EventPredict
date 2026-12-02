<?php

namespace App\Console\Commands;

use App\Services\StockService;
use Illuminate\Console\Command;

class ExpirerCommandes extends Command
{
    protected $signature = 'commandes:expirer';

    protected $description = 'Expire les commandes dont la réservation de 15 minutes est écoulée et libère les billets.';

    public function handle(StockService $stock): int
    {
        $nombre = $stock->expirerCommandesPerimees();

        $this->info("{$nombre} commande(s) expirée(s).");

        return self::SUCCESS;
    }
}
