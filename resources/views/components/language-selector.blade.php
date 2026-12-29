<x-common.dropdown
    id="languageDropdown"
    dropdownId="language-selector-menu"
    dropdownClass="my-0"
    :label="__('header.Select Language')"
    icon="{{ getFlagIcon() }}"
    wrapperClass="dropdown language-selector"
>
    @foreach ([
        [
            'href' => route('lang.switch', ['lang' => 'en']),
            'label' => __('header.English'),
            'icon' => asset('assets/imgs/flags/english.png'),
            'lang' => 'en',
            'active' => app()->getLocale() === 'en',
        ],
        [
            'href' => route('lang.switch', ['lang' => 'sk']),
            'label' => __('header.Slovak'),
            'icon' => asset('assets/imgs/flags/slovakia.png'),
            'lang' => 'sk',
            'active' => app()->getLocale() === 'sk',
        ],
    ] as $item)
        <li class="mb-0">
            <x-common.link
                :href="$item['href']"
                class="language-dropdown-item"
                :title="$item['label']"
                :customAttributes="[
                    'aria-label' => $item['label'],
                    'aria-current' => $item['active'] ? 'true' : 'false',
                    'lang' => $item['lang'],
                    'role' => 'menuitem',
                ]"
            >
                <img src="{{ $item['icon'] }}" alt="{{ $item['label'] }}" class="language-dropdown-item-icon" width="40px"/>
                {{ $item['label'] }}
            </x-common.link>
        </li>
    @endforeach
</x-common.dropdown>
