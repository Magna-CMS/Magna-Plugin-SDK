<?php

declare(strict_types=1);

namespace Magna\Admin\Nav;

/**
 * Represents a navigation group in the Magna admin sidebar.
 * Used by plugins that implement RegistersAdminNavigation.
 */
final class NavGroup
{
    /** @var list<NavItem> */
    private array $items = [];

    /**
     * @param  string  $icon  A Blade Icons name including its set prefix, e.g.
     *                        "heroicon-o-book-open". Core hands it to Filament
     *                        as is, and an unprefixed name cannot be resolved.
     */
    public function __construct(
        public readonly string $label,
        public readonly string $icon = 'heroicon-o-puzzle-piece',
    ) {}

    public static function make(string $label, string $icon = 'heroicon-o-puzzle-piece'): self
    {
        return new self($label, $icon);
    }

    /**
     * @param  list<NavItem>  $items
     */
    public function items(array $items): self
    {
        $clone = new self($this->label, $this->icon);
        $clone->items = $items;

        return $clone;
    }

    /**
     * @return list<NavItem>
     */
    public function getItems(): array
    {
        return $this->items;
    }
}
