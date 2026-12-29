<?php

namespace App\ViewModels\Admin\Product;

use App\Models\Product\Product;
use App\ViewModels\IBaseViewModel;

interface IProductEditViewModel extends IBaseViewModel
{
    public function getProduct(): Product;
}
