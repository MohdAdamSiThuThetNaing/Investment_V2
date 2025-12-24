<?php

namespace App\Nova\Dashboards;

use App\Nova\Metrics\InvestAmountPerDay;
use App\Nova\Metrics\InvestPerDay;
use App\Nova\Metrics\MontylyAndYearly;
use App\Nova\Metrics\TotalUsers;
use App\Nova\Metrics\TotalWithdraws;
use Laravel\Nova\Cards\Help;
use Laravel\Nova\Dashboards\Main as Dashboard;
use Laravel\Nova\Element;

class Main extends Dashboard
{
    /**
     * Get the cards for the dashboard.
     *
     * @return array
     */
    public function cards()
    {
        return [
            (new TotalUsers)->help('This is calculated using all users that are active and not banned.'),
            (new TotalWithdraws())->help('This is total withdraw amount MMK.'),
            (new MontylyAndYearly())->help('This is monthly total plans and yearly plans.'),
            (new InvestAmountPerDay())->width('1/2')->help('This is invest amount  per days.'),
            (new InvestPerDay())->width('1/2')->help('This is invest times per days.'),
        ];
    }
}
