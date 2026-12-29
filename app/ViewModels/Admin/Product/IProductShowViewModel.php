<?php

namespace App\ViewModels\Admin\Product;

use App\Models\Product\Product;
use App\ViewModels\IBaseViewModel;

interface IProductShowViewModel extends IBaseViewModel
{
    public function getProduct(): Product;
}
