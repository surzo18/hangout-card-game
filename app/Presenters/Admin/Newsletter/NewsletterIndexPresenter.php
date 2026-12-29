<?php

namespace App\Presenters\Admin\Newsletter;

use App\Models\Newsletter\Newsletter;
use App\Presenters\BasePresenter;
use App\ViewModels\Admin\Newsletter\NewsletterIndexViewModel;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsletterIndexPresenter extends BasePresenter implements INewsletterIndexPresenter
{
    /**
     * @param NewsletterIndexViewModel $viewModel
     */
    public function __construct(NewsletterIndexViewModel $viewModel)
    {
        parent::__construct($viewModel);
    }

    /**
     * @return iterable<Newsletter>
     */
    public function newsletters(): iterable
    {
        return $this->viewModel->getNewsletters();
    }

    /**
     * Get the paginator instance.
     *
     * @return LengthAwarePaginator
     */
    public function paginator(): LengthAwarePaginator
    {
        return $this->viewModel->getNewsletters();
    }
}
