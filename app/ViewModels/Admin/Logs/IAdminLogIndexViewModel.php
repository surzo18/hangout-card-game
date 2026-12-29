<?php

namespace App\ViewModels\Admin\Logs;

interface IAdminLogIndexViewModel
{
    public function getSelectedFile(): ?string;
    public function getAvailableLogFiles(): array;
    public function getLogs(): array;
}
