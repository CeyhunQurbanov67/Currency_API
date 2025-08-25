<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class FetchCurrency extends Command
{
    protected $signature = "currency:fetch";
    protected $description ="";

    public function handle()
    {
        $currencies = [
            ["base" => "AZN", "symbol" => "TRY"],
            ["base" => "TRY", "symbol" => "AZN"]
        ];
        foreach ($currencies as $currency) {

            $base = $currency["base"];
            $symbol = $currency["symbol"];

            $response = Http::get("https://v6.exchangerate-api.com/v6/74ccf18b97d2e906e89b368a/latest/azn");
            $responseData = $response->json();
            $timestamp = strtotime($responseData["time_last_update_utc"]);
            $date = date("Y-m-d", $timestamp);
            $rate = $responseData["conversion_rates"][$symbol];
            if ($rate) {
                DB::table("currency")->updateOrInsert(
                    [
                        "base" => $base,
                        "symbol" => $symbol,
                        "date" => $date
                    ],
                    [
                        "rate" => $rate,
                        "updated_at" => now(),
                        "created_at" => now()
                    ]
                );
            }
        }
        $this->info("Valyuta kursları bazaya yükləndi");
    }
}
