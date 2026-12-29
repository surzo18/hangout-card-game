<?php

namespace App\ViewModels\Admin\Product;

use App\ViewModels\IBaseViewModel;

interface IProductIndexViewModel extends  IBaseViewModel
{
    /**
     * Get the visible columns used in the product index view.
     *
     * @return array<string>
     */
    public function getColumns(): array;

}
