<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Strings for component 'tool_profilepolicy', language 'de_du', version '5.3'.
 *
 * File documentation for lang/de_du/tool_profilepolicy.php.
 *
 * @package     tool_profilepolicy
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['targetgroup_help'] = 'Wähle eine benannte Profilregel oder „Allgemein“. Das Dokument gilt für alle Personen, auf die seine Regel zutrifft. Bei mehreren zutreffenden Regeln müssen alle zugehörigen Dokumente beantwortet werden. Dieselbe Regel bestimmt, wer das Dokument und seine Dateien lesen kann.';
$string['rulehelp'] = 'Wähle ein administrativ gesperrtes Profilfeld, das nicht bei der Selbstregistrierung abgefragt wird. Eine Regel verleiht keine Kursrechte.';
$string['rulevaluehelp'] = 'Gib den exakten Vergleichswert ein. Groß- und Kleinschreibung wird berücksichtigt. Ein leerer Vergleichswert ist nicht zulässig.';
$string['invalidtargetfield'] = 'Ein konfiguriertes Profilfeld fehlt, ist nicht mehr gesperrt oder hat eine nicht unterstützte Bedingung. Wende dich bitte an die Website-Administration.';
$string['targetminorerror'] = 'Eine Änderung der Zielgruppe oder der Zuordnungsregel erfordert eine neue Dokumentversion. Deaktiviere „Geringfügige Änderungen“.';
$string['activateconfirm'] = '<p>Du bist dabei, die Richtlinie „{$a->name}“ zu aktivieren und die Version „{$a->revision}“ zur aktuellen Version zu machen.</p><p>Personen, für die dieses Dokument gilt, müssen die neue Version beantworten, um die Website nutzen zu können.</p>';
$string['agreepolicies'] = 'Bestätige bitte die folgenden Richtlinien:';
$string['contactdpo'] = 'Hier findest du deine Bestätigungen mit Dokumentversion und Zeitpunkt. Die zuständigen Kontaktstellen stehen in den jeweiligen Dokumenten.';
$string['deleteconfirm'] = '<p>Möchtest du die Richtlinie „{$a->name}“ wirklich löschen?</p><p>Der Vorgang kann nicht rückgängig gemacht werden.</p>';
$string['guestconsentmessage'] = 'Wenn du weiter auf dieser Webseite arbeiten möchtest, bestätige bitte unsere Nutzungsrichtlinie:';
$string['inactivatingconfirm'] = '<p>Du bist dabei, die Richtlinie „{$a->name}“ (Version {$a->revision}) auf „Inaktiv“ zu setzen.</p>';
$string['mustagreetocontinue'] = 'Du musst alle Teile der Richtlinie bestätigen, um fortzufahren.';
$string['nopermissiontoagreedocs_desc'] = 'Du hast nicht die Berechtigung, die Richtlinien zu bestätigen.<br/>Du kannst unsere Website erst nutzen, wenn die folgende Richtlinie bestätigt wurde:';
$string['nopermissiontoagreedocsbehalf_desc'] = 'Du hast nicht die Berechtigung, die Richtlinien im Namen von {$a} zu bestätigen:';
$string['nopermissiontoviewpolicyversion'] = 'Du hast nicht die Berechtigung, diese Richtlinienversion anzuzeigen.';
$string['policyversionacceptedinbehalf'] = 'Diese Richtlinie wurde durch eine andere Person in deinem Namen bestätigt.';
$string['readpolicy'] = 'Lies bitte unsere Regelungen zu „{$a}“';
$string['refertofullpolicytext'] = 'Du findest den vollständigen Text hier: {$a}';
$string['selectpolicyandversion'] = 'Nutze den obigen Filter, um eine Richtlinie und/oder eine Version auszuwählen';
$string['rulefield_help'] = 'Wähle ein administrativ gesperrtes Profilfeld, das nicht bei der Selbstregistrierung abgefragt wird. Eine Regel verleiht keine Kursrechte.';
$string['rulevalue_help'] = 'Gib den exakten Vergleichswert ein. Groß- und Kleinschreibung wird berücksichtigt. Ein leerer Vergleichswert ist nicht zulässig.';
$string['ruleshelp'] = 'Füge für jede benötigte Zielgruppe eine Regel hinzu. Du kannst Name, Profilfeld und Bedingung bearbeiten. Ordne die Dokumente unter „Richtlinien verwalten“ diesen Regeln zu. Regeln, die eine Dokumentversion verwendet, können nicht gelöscht werden.';
$string['rulenameerror'] = 'Gib einen Regelnamen mit höchstens 255 Zeichen ein.';
$string['rulemodeerror'] = 'Wähle eine unterstützte Bedingung.';
$string['rulevalueerror'] = 'Gib einen nicht leeren Vergleichswert ein.';
$string['rulebusy'] = 'Eine andere Regeländerung wird gerade gespeichert. Versuche es bitte erneut.';
$string['missingrule'] = 'Die Zuordnungsregel {$a} existiert nicht mehr. Wähle eine vorhandene Regel.';
$string['rulereferenced'] = 'Diese Regel wird von einer Dokumentversion verwendet und kann nicht gelöscht werden. Du kannst ihren Namen bearbeiten oder eine neue Regel anlegen.';
$string['ruledeleteconfirm'] = 'Möchtest du die ungenutzte Regel „{$a}“ löschen? Der Vorgang kann nicht rückgängig gemacht werden.';
$string['rulecheckboxerror'] = 'Wähle für dieses Kontrollkästchen „Muss aktiviert sein“ oder „Muss deaktiviert sein“.';
