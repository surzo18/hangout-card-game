<?php

namespace App\Presenters\Admin\Newsletter;

use App\Models\Newsletter\Newsletter;
use App\Presenters\IBasePresenter;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface INewsletterIndexPresenter
 *
 * Contract for presenting the newsletter index data.
 */
interface INewsletterIndexPresenter extends IBasePresenter
{
    /**
     * Get the list of newsletters for the index view.
     *
     * @return iterable<Newsletter>
     */
    public function newsletters(): iterable;

    /**
     * Get the paginator instance containing newsletters.
     *
     * @return LengthAwarePaginator
     */
    public function paginator(): LengthAwarePaginator;
}
