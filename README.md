# Profile-based policies for Moodle

This plugin manages policy documents and their versions, and requires users to accept
the documents that apply to their profile. It provides its own site policy handler;
the bundled `tool_policy` component remains separate.

## Configuration

Open "Site administration" → "Users" → "Privacy and policies" → "Profile-based policies"
to manage assignment rules. Use "Add rule" above the list to create as many named profile rules as
you need. Names, fields and conditions are editable. A rule can match a nonempty value or
an exact value. Fields must be administratively locked and excluded from self-registration.
For checkbox fields, choose "Must be checked" or "Must be unchecked". The form detects the
field type and shows only the relevant controls. For other fields, the comparison value is
shown only for "Value equals". Checkbox matching uses the field's default when a user has
no stored value.

Enable this component in Moodle's site policy handler setting. In "Manage policies",
assign each document version to a named rule or "Common". A user matching several rules
receives every corresponding document set. Unclassified accounts receive only common documents.
These markers grant no course roles or permissions. A rule used by any document version,
including an archived version, cannot be deleted. Unused rules can be deleted after confirmation;
their IDs are not reused. Moodle records rule changes in its configuration log.

Upgrading from 0.1.0 preserves the original two rule IDs, profile conditions, documents and
acceptances. A fresh installation starts without predefined rules. Rule names are editable
site content; the interface has formal German in `de` and only differing personal strings
in the `de_du` child language. Neutral strings inherit from `de`.

The field values are read on each authenticated browser request. Newly applicable
documents and new versions require a response before normal protected-site access.
Moodle's existing exceptions for site administrators, authentication steps and technical
webservices remain in place. Mobile applications require their own integration with the
plugin's external functions; selecting this handler does not add mobile screens.

Active documents remain publicly readable. The footer provides one central policy link.
The user profile contains the person's agreements, including earlier genuine records.
The acceptance API rejects unknown, archived and off-target versions. Changing the target
of a published version requires a new version.

Optional per-document acceptance wording can replace the default mandatory checkbox label.
Choose wording that accurately describes the action: acknowledging information and
consenting to processing serve different purposes.

## Evidence and personal data

Each action records the user, document version, status, actor, language and timestamps.
The assignment snapshot records the configured field names, conditions and matching
groups. Individual profile values are not copied. The privacy provider includes these
records in exports. As in upstream Moodle Policies, agreement evidence is retained by
the privacy deletion callbacks. The site operator must define its retention procedure.

## Origin and maintenance

Derived from Moodle 5.3's `tool_policy`, build 2026100500, under GPL-3.0-or-later.
Original copyright notices are retained. Profile assignment additions:
Copyright 2026 Andreas Giesen. Upstream policy changes must be reviewed when upgrading.

Requires Moodle 5.3. Targeted integration tests and a synthetic lecturer's browser
workflow cover Moodle 5.3/MariaDB. The intended production target is Moodle 5.3.1;
deployment there requires separate approval. This private version has not passed a
public-release matrix.
