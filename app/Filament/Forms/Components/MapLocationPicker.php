<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Field;

class MapLocationPicker extends Field
{
    protected string $view = 'filament.forms.components.map-location-picker';

    protected string $latField = 'latitude';

    protected string $lngField = 'longitude';

    public function latField(string $field): static
    {
        $this->latField = $field;

        return $this;
    }

    public function lngField(string $field): static
    {
        $this->lngField = $field;

        return $this;
    }

    public function getLatField(): string
    {
        return $this->latField;
    }

    public function getLngField(): string
    {
        return $this->lngField;
    }
}
