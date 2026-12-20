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
 * Strings for component 'tool_profilepolicy', language 'de', version '5.3'.
 *
 * File documentation for lang/de/tool_profilepolicy.php.
 *
 * @package     tool_profilepolicy
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['targetgroup'] = 'Zuordnungsregel';
$string['confirmationtext'] = 'Bestätigungstext';
$string['confirmationtext_help'] = 'Optionaler Wortlaut neben dem Pflicht-Kontrollkästchen. Leer lassen, um die allgemeine Bestätigung des Dokuments zu verwenden. Änderungen gehören zur Dokumentversion.';
$string['targetgroup_help'] = 'Wählen Sie eine benannte Profilregel oder „Allgemein“. Das Dokument gilt für alle Personen, auf die seine Regel zutrifft. Bei mehreren zutreffenden Regeln müssen alle zugehörigen Dokumente beantwortet werden. Dieselbe Regel bestimmt, wer das Dokument und seine Dateien lesen kann.';
$string['targetcommon'] = 'Allgemein';
$string['targetparticipant'] = 'Teilnehmende';
$string['targetlecturer'] = 'Lehrende';
$string['notselected'] = 'Kein Profilfeld ausgewählt';
$string['rulehelp'] = 'Wählen Sie ein administrativ gesperrtes Profilfeld, das nicht bei der Selbstregistrierung abgefragt wird. Eine Regel verleiht keine Kursrechte.';
$string['rulefield'] = 'Profilfeld';
$string['rulemode'] = 'Bedingung';
$string['rulenonempty'] = 'Wert ist nicht leer';
$string['ruleequals'] = 'Wert entspricht genau';
$string['rulevalue'] = 'Vergleichswert';
$string['rulevaluehelp'] = 'Geben Sie den exakten Vergleichswert ein. Groß- und Kleinschreibung wird berücksichtigt. Ein leerer Vergleichswert ist nicht zulässig.';
$string['notapplicable'] = 'Diese Dokumentversion ist für die gewählte Person nicht aktuell oder nicht anwendbar.';
$string['invalidtargetfield'] = 'Ein konfiguriertes Profilfeld fehlt, ist nicht mehr gesperrt oder hat eine nicht unterstützte Bedingung. Wenden Sie sich bitte an die Website-Administration.';
$string['targetguesterror'] = 'Profilabhängige Dokumente können nicht ausschließlich für Gäste gelten.';
$string['targetminorerror'] = 'Eine Änderung der Zielgruppe oder der Zuordnungsregel erfordert eine neue Dokumentversion. Deaktivieren Sie „Geringfügige Änderungen“.';
$string['notapplicablelabel'] = 'Nicht anwendbar';
$string['privacy:metadata:acceptances:assignment'] = 'Verwendete Zuordnungsregeln und zutreffende Zielgruppen zum Zeitpunkt der Aktion; individuelle Profilwerte werden nicht in den Nachweis eingelesen.';
$string['privacy:metadata:versions:targetgroup'] = 'Zuordnungsregel, auf die diese Dokumentversion verweist.';
$string['privacy:metadata:versions:confirmationtext'] = 'Wortlaut der Bestätigung für diese Dokumentversion.';
$string['acceptanceacknowledgement'] = 'Ich bestätige, dass ich die Einwilligung zu diesen Richtlinien erhalten habe und ich dies im Namen der genannten Personen bestätigen darf.';
$string['acceptancenote'] = 'Bemerkungen';
$string['acceptancepolicies'] = 'Richtlinien';
$string['acceptancessavedsucessfully'] = 'Die Bestätigungen wurden erfolgreich gespeichert.';
$string['acceptancestatusaccepted'] = 'Bestätigt';
$string['acceptancestatusacceptedbehalf'] = 'Im Namen einer anderen Person bestätigt';
$string['acceptancestatusdeclined'] = 'Zurückgewiesen';
$string['acceptancestatusdeclinedbehalf'] = 'Im Namen einer anderen Person zurückgewiesen';
$string['acceptancestatusoverall'] = 'Insgesamt';
$string['acceptancestatuspartial'] = 'Teilweise bestätigt';
$string['acceptancestatuspending'] = 'Abwartend';
$string['acceptanceusers'] = 'Nutzer/innen';
$string['actions'] = 'Aktionen';
$string['activate'] = 'Status auf „Aktiv“ setzen';
$string['activateconfirm'] = '<p>Sie sind dabei, die Richtlinie „{$a->name}“ zu aktivieren und die Version „{$a->revision}“ zur aktuellen Version zu machen.</p><p>Personen, für die dieses Dokument gilt, müssen die neue Version beantworten, um die Website nutzen zu können.</p>';
$string['activateconfirmyes'] = 'Aktivieren';
$string['activating'] = 'Richtlinie aktivieren';
$string['agreepolicies'] = 'Bestätigen Sie bitte die folgenden Richtlinien:';
$string['backtoprevious'] = 'Zurück zur vorherigen Seite';
$string['backtotop'] = 'Zum Seitenanfang';
$string['cachedef_policy_optional'] = 'Cache für optionale / verpflichtende Merkmale für Richtlinienversionen';
$string['consentbulk'] = 'Bestätigung';
$string['consentpagetitle'] = 'Bestätigung';
$string['contactdpo'] = 'Hier finden Sie Ihre Bestätigungen mit Dokumentversion und Zeitpunkt. Die zuständigen Kontaktstellen stehen in den jeweiligen Dokumenten.';
$string['dataproc'] = 'Verarbeitung von personenbezogenen Daten';
$string['declineacknowledgement'] = 'Ich bestätige, eine Anfrage zum Zurückweisen der Bestätigung im Namen der obigen Person bekommen zu haben.';
$string['declinethepolicy'] = 'Nutzerbestätigung zurückweisen';
$string['deleteconfirm'] = '<p>Möchten Sie die Richtlinie „{$a->name}“ wirklich löschen?</p><p>Der Vorgang kann nicht rückgängig gemacht werden.</p>';
$string['deleting'] = 'Version löschen';
$string['editingpolicydocument'] = 'Richtlinie bearbeiten';
$string['errorpolicyversioncompulsory'] = 'Verpflichtende Richtlinien können nicht zurückgewiesen werden!';
$string['errorpolicyversionnotfound'] = 'Es liegt keine Richtlinie mit dieser ID vor.';
$string['errorsaveasdraft'] = 'Kleinere Änderungen können nicht als Entwurf gespeichert werden.';
$string['errorusercantviewpolicyversion'] = 'Die Person hat keinen Zugriff auf diese Richtlinienversion.';
$string['event_acceptance_created'] = 'Richtlinienbestätigung erstellt';
$string['event_acceptance_updated'] = 'Richtlinienbestätigung aktualisiert';
$string['filtercapabilityno'] = 'Berechtigung: kann nicht bestätigen';
$string['filtercapabilityyes'] = 'Berechtigung: kann bestätigen';
$string['filterplaceholder'] = 'Suchbegriff oder ausgewählter Filter';
$string['filterpolicy'] = 'Richtlinie: {$a}';
$string['filterrevision'] = 'Version: {$a}';
$string['filterrevisionstatus'] = 'Version: {$a->name} ({$a->status})';
$string['filterrole'] = 'Rolle: {$a}';
$string['filters'] = 'Filter';
$string['filterstatusdeclined'] = 'Status: zurückgewiesen';
$string['filterstatuspending'] = 'Status: abwartend';
$string['filterstatusyes'] = 'Status: bestätigt';
$string['guestconsent:continue'] = 'Fortsetzen';
$string['guestconsentmessage'] = 'Wenn Sie weiter auf dieser Webseite arbeiten möchten, bestätigen Sie bitte unsere Nutzungsrichtlinie:';
$string['iagree'] = 'Ich stimme {$a} zu.';
$string['iagreetothepolicy'] = 'Bestätigung abgeben';
$string['idontagree'] = 'Ich stimme {$a} nicht zu.';
$string['inactivate'] = 'Status auf „Inaktiv“ setzen';
$string['inactivating'] = 'Richtlinie auf „Inaktiv“ setzen';
$string['inactivatingconfirm'] = '<p>Sie sind dabei, die Richtlinie „{$a->name}“ (Version {$a->revision}) auf „Inaktiv“ zu setzen.</p>';
$string['inactivatingconfirmyes'] = 'Inaktiv';
$string['invalidversionid'] = 'Es gibt keine Richtlinie mit dieser ID!';
$string['irevokethepolicy'] = 'Bestätigung widerrufen';
$string['listactivepolicies'] = 'Liste von aktiven Richtlinien';
$string['managepolicies'] = 'Richtlinien verwalten';
$string['minorchange'] = 'Geringfügige Änderungen';
$string['minorchangeinfo'] = 'Geringfügige Änderungen beeinflussen den Wesensgehalt der Richtlinie nicht. Eine erneute Bestätigung ist nicht erforderlich.';
$string['movedown'] = 'Nach unten';
$string['moveup'] = 'Nach oben';
$string['mustagreetocontinue'] = 'Sie müssen alle Teile der Richtlinie bestätigen, um fortzufahren.';
$string['newpolicy'] = 'Neue Richtlinie';
$string['newversion'] = 'Neue Version';
$string['noactivepolicies'] = 'Es gibt keine Richtlinie mit einer aktiven Version.';
$string['nofiltersapplied'] = 'Keine Filter angewandt';
$string['nopermissiontoagreedocs'] = 'Keine Berechtigung, die Richtlinien zu bestätigen.';
$string['nopermissiontoagreedocs_desc'] = 'Sie haben nicht die Berechtigung, die Richtlinien zu bestätigen.<br/>Sie können unsere Website erst nutzen, wenn die folgende Richtlinie bestätigt wurde:';
$string['nopermissiontoagreedocsbehalf'] = 'Keine Berechtigung, die Richtlinien im Namen dieser Person zu bestätigen';
$string['nopermissiontoagreedocsbehalf_desc'] = 'Sie haben nicht die Berechtigung, die Richtlinien im Namen von {$a} zu bestätigen:';
$string['nopermissiontoagreedocscontact'] = 'Weitere Unterstützung:';
$string['nopermissiontoviewpolicyversion'] = 'Sie haben nicht die Berechtigung, diese Richtlinienversion anzuzeigen.';
$string['nopolicies'] = 'Es ist derzeit keine Version der Richtlinie für registrierte Nutzer/innen aktiviert.';
$string['pluginname'] = 'Profilabhängige Richtlinien';
$string['policiesagreements'] = 'Richtlinien und Bestätigungen';
$string['profilepolicy:accept'] = 'Richtlinien bestätigen';
$string['profilepolicy:acceptbehalf'] = 'Richtlinien im Namen einer anderen Person bestätigen';
$string['profilepolicy:managedocs'] = 'Richtlinien verwalten';
$string['profilepolicy:viewacceptances'] = 'Berichte zu Nutzerbestätigungen anzeigen';
$string['policydocaudience'] = 'Nutzerbestätigung';
$string['policydocaudience_help'] = '„Alle Nutzer/innen“ und „Authentifizierte Nutzer/innen“ setzen eine Anmeldung voraus. In beiden Fällen gilt die Zuordnungsregel. Nur die Kombination „Gäste“ und „Allgemein“ macht das Dokument und seine Dateien vor der Anmeldung zugänglich.';
$string['policydocaudience0'] = 'Alle Nutzer/innen';
$string['policydocaudience1'] = 'Authentifizierte Nutzer/innen';
$string['policydocaudience2'] = 'Gäste';
$string['policydoccontent'] = 'Vollständige Richtlinie';
$string['policydochdrpolicy'] = 'Richtlinie';
$string['policydochdrversion'] = 'Dokumentenversion';
$string['policydocname'] = 'Name';
$string['policydocoptional'] = 'Bestätigung optional';
$string['policydocoptionalno'] = 'Verpflichtend';
$string['policydocoptionalyes'] = 'Optional';
$string['policydocrevision'] = 'Version';
$string['policydocsummary'] = 'Zusammenfassung';
$string['policydocsummary_help'] = 'Dieser Text sollte eine Zusammenfassung oder Vorbemerkung zur Richtlinie bereitstellen, möglicherweise in leicht verständlicher Form und einer klaren einfachen Sprache.';
$string['policydoctype'] = 'Typ';
$string['policydoctype0'] = 'Richtlinie zur Website';
$string['policydoctype1'] = 'Richtlinie zum Datenschutz';
$string['policydoctype2'] = 'Richtlinie für Dritte';
$string['policydoctype99'] = 'Andere Richtlinien';
$string['policydocuments'] = 'Richtliniendokumente';
$string['policynamedversion'] = 'Richtlinie {$a->name} (Version {$a->revision} - {$a->id})';
$string['policypriorityagreement'] = 'Richtlinie anzeigen, bevor weitere Richtlinien angezeigt werden.';
$string['policyversionacceptedinbehalf'] = 'Diese Richtlinie wurde durch eine andere Person in Ihrem Namen bestätigt.';
$string['policyversionacceptedinotherlang'] = 'Dieser Richtlinienversion wurde in einer anderen Sprache zugestimmt.';
$string['previousversions'] = '{$a} frühere Versionen';
$string['privacy:metadata:acceptances'] = 'Infos zu den Nutzerbestätigungen';
$string['privacy:metadata:acceptances:lang'] = 'Sprache, in der die Richtlinie bestätigt wurde';
$string['privacy:metadata:acceptances:note'] = 'Kommentare von Personen, die die Richtlinie im Namen einer anderen Person bestätigt haben.';
$string['privacy:metadata:acceptances:policyversionid'] = 'Version der Richtlinie, die bestätigt wurde';
$string['privacy:metadata:acceptances:status'] = 'Status der Bestätigung';
$string['privacy:metadata:acceptances:timecreated'] = 'Zeitpunkt, zu dem eine Person die Richtlinie bestätigt hat';
$string['privacy:metadata:acceptances:timemodified'] = 'Zeitpunkt, zu dem eine Person ihre Bestätigung aktualisiert hat.';
$string['privacy:metadata:acceptances:userid'] = 'Person, die die Richtlinie bestätigt hat';
$string['privacy:metadata:acceptances:usermodified'] = 'Person, die die Richtlinie bestätigt hat, falls sie im Namen einer anderen Person erfolgt ist.';
$string['privacy:metadata:subsystem:corefiles'] = 'Das Richtlinientool speichert Dateien, die in der Zusammenfassung und im vollständigen Text eingebunden wurden';
$string['privacy:metadata:versions'] = 'Infos zur Richtlinienversion';
$string['privacy:metadata:versions:archived'] = 'Status der Richtlinie (aktiv oder inaktiv)';
$string['privacy:metadata:versions:audience'] = 'Nutzergruppe, die die Richtlinie bestätigen muss';
$string['privacy:metadata:versions:content'] = 'Inhalt dieser Richtlinienversion';
$string['privacy:metadata:versions:contentformat'] = 'Format des Inhaltsfeldes';
$string['privacy:metadata:versions:name'] = 'Name der Richtlinie';
$string['privacy:metadata:versions:policyid'] = 'Richtlinie, der diese Version zugeordnet ist';
$string['privacy:metadata:versions:revision'] = 'Revisionsname dieser Richtlinienversion';
$string['privacy:metadata:versions:summary'] = 'Zusammenfassung dieser Richtlinienversion';
$string['privacy:metadata:versions:summaryformat'] = 'Format des Zusammenfassungsfeldes';
$string['privacy:metadata:versions:timecreated'] = 'Zeitpunkt, zu dem die Richtlinienversion erstellt wurde';
$string['privacy:metadata:versions:timemodified'] = 'Zeitpunkt, zu dem die Richtlinienversion geändert wurde';
$string['privacy:metadata:versions:type'] = 'Richtlinientyp';
$string['privacy:metadata:versions:usermodified'] = 'Person, die die Richtlinie geändert hat';
$string['privacysettings'] = 'Datenschutzeinstellungen';
$string['readpolicy'] = 'Lesen Sie bitte unsere Regelungen zu „{$a}“';
$string['refertofullpolicytext'] = 'Sie finden den vollständigen Text hier: {$a}';
$string['response'] = 'Antwort';
$string['responseby'] = 'Antwortende Person';
$string['responseon'] = 'Datum';
$string['revokeacknowledgement'] = 'Ich bestätige, dass ich im Namen der genannten Personen die Bestätigung widerrufen soll.';
$string['save'] = 'Speichern';
$string['saveasdraft'] = 'Als Entwurf speichern';
$string['selectpolicyandversion'] = 'Nutzen Sie den obigen Filter, um eine Richtlinie und/oder eine Version auszuwählen';
$string['selectuser'] = 'Nutzer/in {$a} auswählen';
$string['selectusersforconsent'] = 'Nutzer/innen auswählen, für die die Bestätigung abgegeben werden soll.';
$string['settodraft'] = 'Neuen Entwurf anlegen';
$string['status'] = 'Status der Richtlinie';
$string['status0'] = 'Entwurf';
$string['status1'] = 'Aktiv';
$string['status2'] = 'Inaktiv';
$string['statusformtitleaccept'] = 'Richtlinie bestätigen';
$string['statusformtitledecline'] = 'Richtlinie ablehnen';
$string['statusformtitlerevoke'] = 'Richtlinie widerrufen';
$string['statusinfo'] = 'Eine Richtlinie mit dem Status „Aktiv“ erfordert beim nächsten Anmelden eine Antwort von den Nutzer/innen, für die sie gilt.';
$string['steppolicies'] = 'Richtlinie {$a->numpolicy} von {$a->totalpolicies}';
$string['useracceptanceactionaccept'] = 'Bestätigen';
$string['useracceptanceactionacceptone'] = '{$a} bestätigen';
$string['useracceptanceactionacceptpending'] = 'Ausstehende Richtlinien bestätigen';
$string['useracceptanceactiondecline'] = 'Ablehnen';
$string['useracceptanceactiondeclineone'] = '{$a} ablehnen';
$string['useracceptanceactiondeclinepending'] = 'Ausstehende Richtlinien ablehnen';
$string['useracceptanceactiondetails'] = 'Details';
$string['useracceptanceactionrevoke'] = 'Widerruf';
$string['useracceptanceactionrevokeall'] = 'Bestätigung der Richtlinien widerrufen';
$string['useracceptanceactionrevokeone'] = 'Bestätigung von {$a} widerrufen';
$string['useracceptancecount'] = '{$a->agreedcount} von {$a->userscount} ({$a->percent}%)';
$string['useracceptancecountna'] = 'N/A';
$string['useracceptances'] = 'Nutzerbestätigungen';
$string['userpolicysettings'] = 'Richtlinien';
$string['usersaccepted'] = 'Bestätigungen';
$string['viewarchived'] = 'Frühere Versionen anzeigen';
$string['viewconsentpageforuser'] = 'Diese Seite im Namen von {$a} anzeigen';
$string['rulefield_help'] = 'Wählen Sie ein administrativ gesperrtes Profilfeld, das nicht bei der Selbstregistrierung abgefragt wird. Eine Regel verleiht keine Kursrechte.';
$string['rulevalue_help'] = 'Geben Sie den exakten Vergleichswert ein. Groß- und Kleinschreibung wird berücksichtigt. Ein leerer Vergleichswert ist nicht zulässig.';
$string['managerules'] = 'Zuordnungsregeln';
$string['addrule'] = 'Regel hinzufügen';
$string['editrule'] = 'Regel bearbeiten';
$string['rulename'] = 'Regelname';
$string['ruleshelp'] = 'Fügen Sie für jede benötigte Zielgruppe eine Regel hinzu. Sie können Name, Profilfeld und Bedingung bearbeiten. Ordnen Sie die Dokumente unter „Richtlinien verwalten“ diesen Regeln zu. Regeln, die eine Dokumentversion verwendet, können nicht gelöscht werden.';
$string['rulenameerror'] = 'Geben Sie einen Regelnamen mit höchstens 255 Zeichen ein.';
$string['rulemodeerror'] = 'Wählen Sie eine unterstützte Bedingung.';
$string['rulevalueerror'] = 'Geben Sie einen nicht leeren Vergleichswert ein.';
$string['invalidrule'] = 'Die Regel konnte nicht gespeichert werden: {$a}';
$string['rulebusy'] = 'Eine andere Regeländerung wird gerade gespeichert. Versuchen Sie es bitte erneut.';
$string['missingrule'] = 'Die Zuordnungsregel {$a} existiert nicht mehr. Wählen Sie eine vorhandene Regel.';
$string['rulereferenced'] = 'Diese Regel wird von einer Dokumentversion verwendet und kann nicht gelöscht werden. Sie können ihren Namen bearbeiten oder eine neue Regel anlegen.';
$string['ruledeleteconfirm'] = 'Möchten Sie die ungenutzte Regel „{$a}“ löschen? Der Vorgang kann nicht rückgängig gemacht werden.';
$string['ruledeleted'] = 'Die Regel wurde gelöscht.';
$string['rulesaved'] = 'Die Regel wurde gespeichert.';
$string['checkboxstate'] = 'Erforderlicher Zustand des Kontrollkästchens';
$string['checkboxstate_help'] = 'Die Regel prüft den erforderlichen Zustand des Kontrollkästchens. „Muss deaktiviert sein“ kann auch Personen ohne gesetztes Merkmal einschließen. Ohne gespeicherten Wert gilt der Standardwert des Profilfelds.';
$string['rulechecked'] = 'Muss aktiviert sein';
$string['ruleunchecked'] = 'Muss deaktiviert sein';
$string['adminhelp'] = 'Hilfe zu profilabhängigen Richtlinien';
$string['adminhelptopics'] = 'Hilfethemen';
$string['adminhelpmore'] = 'Mehr dazu im Hilfepanel';
$string['adminhelp_overview'] = 'Richtlinienverwaltung einrichten';
$string['adminhelp_overview_help'] = 'Die ausgewählte Richtlinienverwaltung bestimmt, welche Dokumente beantwortet werden müssen.';
$string['adminhelp_overview_article'] = '<p>Die Richtlinienverwaltung wird in der Website-Administration unter Datenschutz und Richtlinien ausgewählt. Anschließend lassen sich die benötigten Profilregeln und unter „Richtlinien verwalten“ die Dokumente anlegen und aktivieren.</p><p>Dieses Plugin verwaltet eigene Dokumente und Bestätigungsnachweise. Vorhandene Dokumente aus Moodles nativer Richtlinienverwaltung werden nicht automatisch übernommen. Vor einem Wechsel auf einer bestehenden Website sollten die benötigten Dokumenttexte vorbereitet und erneute Bestätigungsanforderungen berücksichtigt werden. Angemeldete Personen sehen die ihnen zugeordneten Dokumente. Nur Dokumente für „Gäste“ sind öffentlich lesbar.</p>';
$string['adminhelp_rules'] = 'Administration: Profilregeln';
$string['adminhelp_rules_help'] = 'Ein Dokument kann einer benannten Regel zugeordnet werden. Bei mehreren passenden Regeln werden alle zugehörigen Dokumente angezeigt.';
$string['adminhelp_rules_article'] = '<p>„Regel hinzufügen“ legt eine benannte Zuordnung anhand eines benutzerdefinierten Profilfelds an. Verfügbar sind administrativ gesperrte Felder, die nicht bei der Selbstregistrierung abgefragt werden. Diese Felder müssen durch vertrauenswürdige Administration oder Integrationen gepflegt werden.</p><p>Textfelder unterstützen „Wert ist nicht leer“ und „Wert entspricht genau“. Kontrollkästchen bieten „Muss aktiviert sein“ und „Muss deaktiviert sein“. Ohne gespeicherten Wert gilt der Feldstandard; ein ausdrücklich leerer Wert zählt als deaktiviert. „Muss deaktiviert sein“ kann daher auch Personen ohne gespeichertes Merkmal einschließen.</p><p>Allgemeine Dokumente gelten für die konfigurierte Zielgruppe. Mehrere passende Regeln ergeben die Vereinigung ihrer Dokumente. Regeln vergeben keine Kursrechte. Jede referenzierende Dokumentversion, auch eine archivierte, verhindert das Löschen ihrer Regel. IDs gelöschter ungenutzter Regeln werden nicht wiederverwendet.</p>';
$string['adminhelp_documents'] = 'Dokumente und Versionen';
$string['adminhelp_documents_help'] = 'Eine neue aktive Version kann eine erneute Antwort erfordern. Für eine geänderte veröffentlichte Zuordnung ist eine neue Version nötig.';
$string['adminhelp_documents_article'] = '<p>„Richtlinien verwalten“ zeigt Dokumente mit Entwürfen sowie aktiven und archivierten Versionen. Jede Version hat eine Zielgruppe und eine Zuordnungsregel. Vor der Aktivierung sollte die Zielgruppe geprüft werden. Nur „Gäste“ mit „Allgemein“ erlaubt öffentlichen Zugriff. „Alle Nutzer/innen“ setzt eine Anmeldung voraus. Nach einem Profilwechsel bleiben die angenommenen oder abgelehnten Fassungen im persönlichen Nachweis lesbar.</p><p>Ein Pflichtdokument muss akzeptiert werden. Bei einem optionalen Dokument ist eine ausdrückliche Annahme oder Ablehnung nötig, bevor der Website-Zugang als vollständig bestätigt gilt. Eigene Bestätigungstexte sollten die Handlung genau beschreiben, etwa die Kenntnisnahme einer Information oder eine Einwilligung.</p><p>Die Zuordnung einer veröffentlichten Version bleibt erhalten. Für eine andere Zielgruppe oder Regel ist eine neue Version nötig. Profiländerungen und neu zutreffende Versionen werden bei angemeldeten Browseraufrufen erneut geprüft. Für Website-Administratoren und technische Webservice-Aufrufe gelten weiterhin die dokumentierten Ausnahmen der Richtlinienverwaltung.</p>';
$string['adminhelp_evidence'] = 'Bestätigungsnachweise und Aufbewahrung';
$string['adminhelp_evidence_help'] = 'Die Historie hält die tatsächliche Antwort und die damals verwendeten Zuordnungsregeln fest.';
$string['adminhelp_evidence_article'] = '<p>Bestätigungsnachweise enthalten Nutzerkonto, Dokumentversion, Antwort, ausführende Person, Sprache und Zeitpunkte. Der Zuordnungsnachweis speichert Regelnamen, Bedingungen und zutreffende Gruppen, ohne individuelle Profilwerte zu kopieren. Spätere Profiländerungen erhalten frühere echte Antworten.</p><p>Berichte und stellvertretende Bestätigungen benötigen getrennte Rechte. Bei stellvertretenden Aktionen ist festzuhalten, wie die Antwort eingeholt wurde. Datenschutzexporte enthalten diese Nachweise. Wie bei Moodles nativer Richtlinienverwaltung erhalten die Datenschutz-Löschfunktionen die Bestätigungsnachweise; die Website-Verantwortlichen müssen eine eigene Aufbewahrungspraxis festlegen.</p>';
$string['rulecheckboxerror'] = 'Wählen Sie für dieses Kontrollkästchen „Muss aktiviert sein“ oder „Muss deaktiviert sein“.';
$string['rulevalueunused'] = 'Bei „Wert ist nicht leer“ wird kein Vergleichswert verwendet.';
