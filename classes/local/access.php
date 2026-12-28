<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_servicemanager\local;

/**
 * Who can look at what the plugin has.
 *
 * Looking is allowed to whoever has the capability to view or the one to manage, so every page, function and link that only
 * shows something asks here.
 *
 * @package    local_servicemanager
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class access {
    /** @var string[] The capabilities that allow looking; any one of them is enough. */
    public const VIEW_CAPABILITIES = ['local/servicemanager:view', 'local/servicemanager:manage'];

    /**
     * Stop whoever cannot look.
     *
     * @param \context $context Context where the capabilities are checked.
     * @throws \required_capability_exception If the person has none of them; it names the capability to view.
     */
    public static function require_view(\context $context): void {
        if (!has_any_capability(self::VIEW_CAPABILITIES, $context)) {
            throw new \required_capability_exception($context, self::VIEW_CAPABILITIES[0], 'nopermissions', '');
        }
    }
}
