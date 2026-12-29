<nav class="main-navbar" role="navigation">
    <ul class="main-navbar-list">
        <li class="main-navbar-item">
            <x-common.link
                href="#follow-us"
                :title="__('header.Go to the \'Follow Us\' section')">
                @lang('header.Follow us')
            </x-common.link>
        </li>
        <li class="main-navbar-item">
            <x-common.link
                href="#subscribe"
                :title="__('header.Go to the \'Subscribe\' section')">
                @lang('header.Subscribe')
            </x-common.link>
        </li>
        <li class="main-navbar-item">
            <x-common.link
                href="#reading-sucks"
                :title="__('header.Go to the \'How to play\' section')">
                @lang('header.How to play')
            </x-common.link>
        </li>
    </ul>
    <div class="navbar-line"></div>
</nav>
