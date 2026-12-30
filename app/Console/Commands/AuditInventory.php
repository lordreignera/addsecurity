<?php

namespace App\Console\Commands;

use App\Services\InventoryAuditService;
use Illuminate\Console\Command;

class AuditInventory extends Command
{
    protected $signature = 'addsecurity:audit-inventory';

    protected $description = 'Check product balances, received stock, batch locations and recorded sale margins without changing data';

    public function handle(InventoryAuditService $audit): int
    {
        $issues = $audit->issues();
        if ($issues !== []) {
            $this->table(['Product code', 'Check / reference', 'Issue'], $issues);
            $this->error(count($issues).' issue(s) found. No records were changed.');

            return self::FAILURE;
        }

        $this->info('Inventory balances and recorded sale margins reconcile. No records were changed.');

        return self::SUCCESS;
    }
}
