<?php

namespace App\Services\Settings;

use App\Repositories\Settings\SettingRepository;
use App\Services\BaseService;

/**
 * Class SettingService
 *
 * Provides a high-level interface for managing application settings
 * by utilizing the SettingRepository.
 *
 * @package App\Services
 */
class SettingsService extends BaseService implements ISettingsService
{
    protected SettingRepository $repository;

    /**
     * Constructor.
     *
     * @param SettingRepository $repository The repository for settings.
     */
    public function __construct(SettingRepository $repository)
    {
        $this->repository = $repository;
    }
}
