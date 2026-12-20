# Profile-based policies for Moodle

Manage policy documents for different groups of users, using named rules based on custom
profile fields. A person matching several rules receives all relevant documents. Common
documents cover everyone in their configured audience.

## Requirements and installation

This release supports Moodle 5.3 with PHP 8.3 or later as supported by Moodle.

1. Extract the installation ZIP into `admin/tool/profilepolicy` in Moodle's public directory.
2. Open **Site administration > Notifications** to complete installation.
3. Open **Site administration > Users > Privacy and policies > Profile-based policies** and add
   the assignment rules you need.
4. Select **Profile-based policies** as the **Site policy handler** under **Policy settings**.
5. Create documents under **Manage policies**, assign their audience and rule, then activate them
   when their content is ready.

Before switching an established site's handler, prepare the document texts and plan the cutover,
including any new requests for acceptance. This component keeps its own documents and records,
separate from Moodle's
bundled Policies tool (`tool_policy`). Existing documents and acceptances are not imported
automatically. Keep those original records when changing handlers.

## Profile rules

Each rule has an editable name, profile field and condition. Eligible fields must be
administratively locked and excluded from self-registration. Maintain these fields through
trusted administration or integrations.

For text fields, choose **Value is not empty** or **Value equals**. Checkbox fields offer
**Must be checked** and **Must be unchecked**. When no checkbox value is stored, the field's
default applies. An explicitly empty checkbox value counts as unchecked, so an unchecked rule
can include accounts without a stored marker.

Assign each document version to a named rule or **Common**. Rules control document assignment;
they grant no course roles or permissions. A rule referenced by any document version, including
an archived version, cannot be deleted. Unused deleted rule IDs are not reused. Moodle records
rule changes in its configuration log.

The administration pages include contextual help with examples, prerequisites and retention
information. The interface is available in English, formal German (`de`) and personal German
(`de_du`). Neutral strings in `de_du` inherit from `de`.

## Documents and responses

Documents have draft, active and archived versions. A compulsory document requires acceptance.
An optional document requires an explicit accept or decline response before the user's response
set is complete. Custom confirmation wording can describe the particular action, such as
acknowledging information or giving consent.

Changing a published version's assignment requires a new version. Profile assignment is checked
again on authenticated browser requests, including profile changes and newly applicable versions.
Moodle's exceptions for administrators, authentication steps and technical webservices remain in
place. The Moodle app requires a separate integration; this plugin does not add app screens.

The footer links to the policies available to the current user. The same access rules apply
to summaries, full texts and attached files. Both "All users" (the previous default) and
"Authenticated users" require login. People respond to their assigned documents after login.
Only active documents set to "Guests" and "Common" are public. Review these settings before
upgrading if visitors need to read a policy before they sign in.

After a profile change, people can still read the exact versions they accepted or declined
in their agreement history. Acceptance requests reject unknown, archived and out-of-target
versions. Upgrading this plugin preserves its existing rules, document versions
and genuine acceptance records.

## Permissions and retention

Site configuration permission is required to maintain assignment rules. Document management,
viewing acceptance reports and accepting on behalf of another person use separate capabilities:
`tool/profilepolicy:managedocs`, `tool/profilepolicy:viewacceptances` and
`tool/profilepolicy:acceptbehalf`. An on-behalf action should describe how the response was obtained.

Each response records the user, document version, status, actor, language and timestamps.
The assignment snapshot records configured rule names, conditions and matched groups without
copying individual profile values. A later profile change preserves earlier genuine responses.

Privacy exports include these records. As in Moodle Policies, the privacy deletion callbacks
retain agreement evidence. The site operator must define its retention procedure.

## Licence and origin

Derived from Moodle 5.3's Policies tool under the GNU GPL version 3 or later. Original copyright
notices are retained, including David Mudrák and the other Moodle contributors. Profile assignment
and maintenance additions are copyright 2026 Andreas Giesen.

Available free of charge under the terms of the applicable license. See [COPYING.txt](COPYING.txt)
for the full licence and warranty notice. The bundled jQuery EU Cookie Law popups library retains
its MIT attribution in `thirdpartylibs.xml`.
