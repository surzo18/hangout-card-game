<?php

namespace App\ViewModels\Admin\Newsletter;

use App\ViewModels\IBaseViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface INewsletterIndexViewModel extends IBaseViewModel
{
    public function getNewsletters(): LengthAwarePaginator;
}
