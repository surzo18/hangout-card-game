<?php

namespace App\ViewModels\Admin\Newsletter;

use App\Models\Newsletter\Newsletter;
use App\ViewModels\BaseViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NewsletterIndexViewModel extends BaseViewModel implements INewsletterIndexViewModel
{
    public function __construct(
        public readonly LengthAwarePaginator $newsletters
    )
    {
    }

    /**
     * @return LengthAwarePaginator<Newsletter>
     */
    public function getNewsletters(): LengthAwarePaginator
    {
        return $this->newsletters;
    }
}
