<?php

declare(strict_types=1);

namespace Magna\Contracts;

/**
 * Optional companion to SiteKitSection: lets a theme's demo content be taken
 * back out of a site.
 *
 * Kept separate from SiteKitSection on purpose. Adding a method there would
 * make every section that already implements it unloadable; a section that
 * does not implement this simply has its rows left in place, and the removal
 * says so.
 *
 * The caller decides what may go. It hands over only rows that diff() reports
 * as neither added nor changed, so every row is still exactly as the kit
 * ships it and can be brought back with a fresh import. The section still
 * owns its own last word: a row it must not remove (a form that has
 * submissions, a record something else depends on) is skipped, not removed,
 * and is reported through keep().
 *
 * Rows are matched by the same stable identity the section's diff() and
 * apply() use (handle, slug, name), never by id.
 */
interface RemovesSiteKitRows
{
    /**
     * Why a row must stay even though it is untouched, or null when it may
     * be removed. Asked before remove(), so a removal can be previewed.
     *
     * @param  array<string, mixed>  $row
     */
    public function keep(array $row): ?string;

    /**
     * Remove the given untouched rows; returns how many were removed. Runs
     * inside the caller's transaction, so throw only when the section as a
     * whole cannot remove, and skip any row keep() would hold.
     *
     * @param  list<array<string, mixed>>  $rows
     */
    public function remove(array $rows, ?string $actorId = null): int;
}
