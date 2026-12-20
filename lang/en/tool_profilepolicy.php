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

/**
 * Plugin strings are defined here.
 *
 * File documentation for lang/en/tool_profilepolicy.php.
 *
 * @package     tool_profilepolicy
 * @category    string
 * @copyright   2018 David Mudrák <david@moodle.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['targetgroup'] = 'Assignment rule';
$string['confirmationtext'] = 'Acceptance wording';
$string['confirmationtext_help'] = 'Optional wording beside the mandatory checkbox. Leave blank for the default document acceptance. Wording belongs to the document version.';
$string['targetgroup_help'] = 'Select a named profile rule or "Common". A document applies to everyone who matches its rule. People who match several rules must respond to all corresponding documents. The same rule controls access to the document and its files.';
$string['targetcommon'] = 'Common';
$string['targetparticipant'] = 'Participants';
$string['targetlecturer'] = 'Lecturers';
$string['notselected'] = 'No profile field selected';
$string['rulehelp'] = 'Select an administratively locked profile field excluded from self-registration. A rule grants no course permissions.';
$string['rulefield'] = 'Profile field';
$string['rulemode'] = 'Condition';
$string['rulenonempty'] = 'Value is not empty';
$string['ruleequals'] = 'Value equals';
$string['rulevalue'] = 'Expected value';
$string['rulevaluehelp'] = 'Enter the exact comparison value. Matching is case-sensitive. An empty comparison value is not allowed.';
$string['notapplicable'] = 'This document version is not current or does not apply to the selected user.';
$string['invalidtargetfield'] = 'A configured profile field is missing, is no longer locked or has an unsupported condition. Contact the site administrator.';
$string['targetguesterror'] = 'Profile-based documents cannot target guests only.';
$string['targetminorerror'] = 'Changing the audience or assignment rule requires a new document version. Clear "Minor change".';
$string['notapplicablelabel'] = 'Not applicable';
$string['privacy:metadata:acceptances:assignment'] = 'Assignment rules and matching audiences at the time of this action, without reading individual profile values into the snapshot.';
$string['privacy:metadata:versions:targetgroup'] = 'The assignment rule referenced by this document version.';
$string['privacy:metadata:versions:confirmationtext'] = 'Acceptance wording for this document version.';
$string['acceptanceacknowledgement'] = 'I acknowledge that I have received a request to give consent on behalf of the above user(s).';
$string['acceptancenote'] = 'Remarks';
$string['acceptancepolicies'] = 'Policies';
$string['acceptancessavedsucessfully'] = 'The agreements have been saved successfully.';
$string['acceptancestatusaccepted'] = 'Accepted';
$string['acceptancestatusacceptedbehalf'] = 'Accepted on user\'s behalf';
$string['acceptancestatusdeclined'] = 'Declined';
$string['acceptancestatusdeclinedbehalf'] = 'Declined on user\'s behalf';
$string['acceptancestatusoverall'] = 'Overall';
$string['acceptancestatuspartial'] = 'Partially accepted';
$string['acceptancestatuspending'] = 'Pending';
$string['acceptanceusers'] = 'Users';
$string['actions'] = 'Actions';
$string['activate'] = 'Set status to "Active"';
$string['activating'] = 'Activating a policy';
$string['activateconfirm'] = '<p>You are about to activate policy <em>\'{$a->name}\'</em> and make version <em>\'{$a->revision}\'</em> the current one.</p><p>Users to whom this document applies must respond to the new version before using the site.</p>';
$string['activateconfirmyes'] = 'Activate';
$string['agreepolicies'] = 'Agree to the following policies:';
$string['backtoprevious'] = 'Go back to previous page';
$string['backtotop'] = 'Back to top';
$string['cachedef_policy_optional'] = 'Cache of the optional/compulsory flag for policy versions';
$string['consentbulk'] = 'Consent';
$string['consentpagetitle'] = 'Consent';
$string['contactdpo'] = 'Your agreements are listed with their document version and date. Contact details are provided in the respective documents.';
$string['dataproc'] = 'Personal data processing';
$string['declineacknowledgement'] = 'I acknowledge that I have received a request to decline consent on behalf of the above user(s).';
$string['declinethepolicy'] = 'Decline user consent';
$string['deleting'] = 'Deleting a version';
$string['deleteconfirm'] = '<p>Are you sure you want to delete policy <em>\'{$a->name}\'</em>?</p><p>This operation can not be undone.</p>';
$string['editingpolicydocument'] = 'Editing policy';
$string['errorpolicyversioncompulsory'] = 'Compulsory policies cannot be declined!';
$string['errorpolicyversionnotfound'] = 'There isn\'t any policy version with this identifier.';
$string['errorsaveasdraft'] = 'Minor change can not be saved as draft';
$string['errorusercantviewpolicyversion'] = 'The user doesn\'t have access to this policy version.';
$string['event_acceptance_created'] = 'User policy agreement created';
$string['event_acceptance_updated'] = 'User policy agreement updated';
$string['filtercapabilityno'] = 'Permission: Can not agree';
$string['filtercapabilityyes'] = 'Permission: Can agree';
$string['filterrevision'] = 'Version: {$a}';
$string['filterrevisionstatus'] = 'Version: {$a->name} ({$a->status})';
$string['filterrole'] = 'Role: {$a}';
$string['filters'] = 'Filters';
$string['filterstatusdeclined'] = 'Status: Declined';
$string['filterstatuspending'] = 'Status: Pending';
$string['filterstatusyes'] = 'Status: Agreed';
$string['filterplaceholder'] = 'Search keyword or select filter';
$string['filterpolicy'] = 'Policy: {$a}';
$string['guestconsent:continue'] = 'Continue';
$string['guestconsentmessage'] = 'If you continue browsing this website, you agree to our policies:';
$string['iagree'] = 'I agree to the {$a}.';
$string['idontagree'] = 'I don\'t agree to the {$a}.';
$string['iagreetothepolicy'] = 'Give consent';
$string['inactivate'] = 'Set status to "Inactive"';
$string['inactivating'] = 'Inactivating a policy';
$string['inactivatingconfirm'] = '<p>You are about to inactivate policy <em>\'{$a->name}\'</em> version <em>\'{$a->revision}\'</em>.</p>';
$string['inactivatingconfirmyes'] = 'Inactivate';
$string['invalidversionid'] = 'There is no policy with this identifier!';
$string['irevokethepolicy'] = 'Withdraw user consent';
$string['listactivepolicies'] = 'List of active policies';
$string['minorchange'] = 'Minor change';
$string['minorchangeinfo'] = 'A minor change does not alter the meaning of the policy. Users are not required to agree to the policy again if the edit is marked as a minor change.';
$string['managepolicies'] = 'Manage policies';
$string['movedown'] = 'Move down';
$string['moveup'] = 'Move up';
$string['mustagreetocontinue'] = 'Before continuing you need to acknowledge all these policies.';
$string['newpolicy'] = 'New policy';
$string['newversion'] = 'New version';
$string['noactivepolicies'] = 'There are no policies with an active version.';
$string['nofiltersapplied'] = 'No filters applied';
$string['nopermissiontoagreedocs'] = 'No permission to agree to the policies.';
$string['nopermissiontoagreedocs_desc'] = 'You do not have permission to agree to these policies.<br />You can use this site after the following policies have been agreed:';
$string['nopermissiontoagreedocsbehalf'] = 'No permission to agree to the policies on behalf of this user.';
$string['nopermissiontoagreedocsbehalf_desc'] = 'You do not have permission to agree to the following policies on behalf of {$a}:';
$string['nopermissiontoagreedocscontact'] = 'For more help:';
$string['nopermissiontoviewpolicyversion'] = 'You do not have permissions to view this policy version.';
$string['nopolicies'] = 'There are no policies for registered users with an active version.';
$string['selectpolicyandversion'] = 'Use the filter above to select policy and/or version';
$string['steppolicies'] = 'Policy {$a->numpolicy} out of {$a->totalpolicies}';
$string['pluginname'] = 'Profile-based policies';
$string['policiesagreements'] = 'Policies and agreements';
$string['profilepolicy:accept'] = 'Agree to the policies';
$string['profilepolicy:acceptbehalf'] = 'Give consent for policies on someone else\'s behalf';
$string['profilepolicy:managedocs'] = 'Manage policies';
$string['profilepolicy:viewacceptances'] = 'View user agreement reports';
$string['policydocaudience'] = 'User consent';
$string['policydocaudience_help'] = 'Both "All users" and "Authenticated users" require login and follow the assignment rule. Only "Guests" with "Common" makes the document and its files available before login.';
$string['policydocaudience0'] = 'All users';
$string['policydocaudience1'] = 'Authenticated users';
$string['policydocaudience2'] = 'Guests';
$string['policydoccontent'] = 'Full policy';
$string['policydochdrpolicy'] = 'Policy';
$string['policydochdrversion'] = 'Document version';
$string['policydocname'] = 'Name';
$string['policydocoptional'] = 'Agreement optional';
$string['policydocoptionalyes'] = 'Optional';
$string['policydocoptionalno'] = 'Compulsory';
$string['policydocrevision'] = 'Version';
$string['policydocsummary'] = 'Summary';
$string['policydocsummary_help'] = 'This text should provide a summary of the policy, potentially in a simplified and easily accessible form, using clear and plain language.';
$string['policydoctype'] = 'Type';
$string['policydoctype0'] = 'Site policy';
$string['policydoctype1'] = 'Privacy policy';
$string['policydoctype2'] = 'Third parties policy';
$string['policydoctype99'] = 'Other policy';
$string['policydocuments'] = 'Policy documents';
$string['policynamedversion'] = 'Policy {$a->name} (version {$a->revision} - {$a->id})';
$string['policypriorityagreement'] = 'Show policy before showing other policies';
$string['policyversionacceptedinbehalf'] = 'Consent for this policy has been given on your behalf.';
$string['policyversionacceptedinotherlang'] = 'Consent for this policy version has been given in a different language.';
$string['previousversions'] = '{$a} previous versions';
$string['privacy:metadata:acceptances'] = 'Information about policy agreements made by users.';
$string['privacy:metadata:acceptances:policyversionid'] = 'The version of the policy for which consent was given.';
$string['privacy:metadata:acceptances:userid'] = 'The user for whom this policy agreement relates to.';
$string['privacy:metadata:acceptances:status'] = 'The status of the agreement.';
$string['privacy:metadata:acceptances:lang'] = 'The language used to display the policy when consent was given.';
$string['privacy:metadata:acceptances:usermodified'] = 'The user who gave consent for the policy, if made on behalf of another user.';
$string['privacy:metadata:acceptances:timecreated'] = 'The time when the user agreed to the policy.';
$string['privacy:metadata:acceptances:timemodified'] = 'The time when the user updated their agreement.';
$string['privacy:metadata:acceptances:note'] = 'Any comments added by a user when giving consent on behalf of another user.';
$string['privacy:metadata:subsystem:corefiles'] = 'The policy tool stores files included in the summary and full policy.';
$string['privacy:metadata:versions'] = 'Policy version information.';
$string['privacy:metadata:versions:name'] = 'The name of the policy.';
$string['privacy:metadata:versions:type'] = 'Policy type.';
$string['privacy:metadata:versions:audience'] = 'The type of users required to give their consent.';
$string['privacy:metadata:versions:archived'] = 'The policy status (active or inactive).';
$string['privacy:metadata:versions:usermodified'] = 'The user who modified the policy.';
$string['privacy:metadata:versions:timecreated'] = 'The time that this version of the policy was created.';
$string['privacy:metadata:versions:timemodified'] = 'The time that this version of the policy was updated.';
$string['privacy:metadata:versions:policyid'] = 'The policy that this version is associated with.';
$string['privacy:metadata:versions:revision'] = 'The revision name of this version of the policy.';
$string['privacy:metadata:versions:summary'] = 'The summary of this version of the policy.';
$string['privacy:metadata:versions:summaryformat'] = 'The format of the summary field.';
$string['privacy:metadata:versions:content'] = 'The content of this version of the policy.';
$string['privacy:metadata:versions:contentformat'] = 'The format of the content field.';
$string['privacysettings'] = 'Privacy settings';
$string['readpolicy'] = 'Read {$a}';
$string['refertofullpolicytext'] = 'Read the full {$a} to review the text.';
$string['response'] = 'Response';
$string['responseby'] = 'Respondent';
$string['responseon'] = 'Date';
$string['revokeacknowledgement'] = 'I acknowledge that I have received a request to withdraw consent on behalf of the above user(s).';
$string['save'] = 'Save';
$string['saveasdraft'] = 'Save as draft';
$string['selectuser'] = 'Select user {$a}';
$string['selectusersforconsent'] = 'Select users to give consent on behalf of.';
$string['settodraft'] = 'Create a new draft';
$string['status'] = 'Policy status';
$string['statusformtitleaccept'] = 'Accepting policy';
$string['statusformtitledecline'] = 'Declining policy';
$string['statusformtitlerevoke'] = 'Withdrawing policy';
$string['statusinfo'] = 'A policy with "Active" status requires a response from the users to whom it applies when they next log in.';
$string['status0'] = 'Draft';
$string['status1'] = 'Active';
$string['status2'] = 'Inactive';
$string['useracceptanceactionaccept'] = 'Accept';
$string['useracceptanceactionacceptone'] = 'Accept {$a}';
$string['useracceptanceactionacceptpending'] = 'Accept pending policies';
$string['useracceptanceactiondecline'] = 'Decline';
$string['useracceptanceactiondeclineone'] = 'Decline {$a}';
$string['useracceptanceactiondeclinepending'] = 'Decline pending policies';
$string['useracceptanceactiondetails'] = 'Details';
$string['useracceptanceactionrevoke'] = 'Withdraw';
$string['useracceptanceactionrevokeall'] = 'Withdraw accepted policies';
$string['useracceptanceactionrevokeone'] = 'Withdraw acceptance of {$a}';
$string['useracceptancecount'] = '{$a->agreedcount} of {$a->userscount} ({$a->percent}%)';
$string['useracceptancecountna'] = 'N/A';
$string['useracceptances'] = 'User agreements';
$string['userpolicysettings'] = 'Policies';
$string['usersaccepted'] = 'Agreements';
$string['viewarchived'] = 'View previous versions';
$string['viewconsentpageforuser'] = 'Viewing this page on behalf of {$a}';
$string['rulefield_help'] = 'Select an administratively locked profile field excluded from self-registration. A rule grants no course permissions.';
$string['rulevalue_help'] = 'Enter the exact comparison value. Matching is case-sensitive. An empty comparison value is not allowed.';
$string['managerules'] = 'Assignment rules';
$string['addrule'] = 'Add rule';
$string['editrule'] = 'Edit rule';
$string['rulename'] = 'Rule name';
$string['ruleshelp'] = 'Add a rule for each audience you need. You can edit the name, profile field and condition. Assign documents to these rules in "Manage policies". Rules used by a document version cannot be deleted.';
$string['rulenameerror'] = 'Enter a rule name with no more than 255 characters.';
$string['rulemodeerror'] = 'Select a supported condition.';
$string['rulevalueerror'] = 'Enter a nonempty comparison value.';
$string['invalidrule'] = 'The rule could not be saved: {$a}';
$string['rulebusy'] = 'Another rule change is being saved. Try again.';
$string['missingrule'] = 'Assignment rule {$a} no longer exists. Select an existing rule.';
$string['rulereferenced'] = 'This rule is used by a document version and cannot be deleted. You can edit its name or create a new rule.';
$string['ruledeleteconfirm'] = 'Delete the unused rule "{$a}"? This cannot be undone.';
$string['ruledeleted'] = 'The rule has been deleted.';
$string['rulesaved'] = 'The rule has been saved.';
$string['checkboxstate'] = 'Required checkbox state';
$string['checkboxstate_help'] = 'The rule checks the required checkbox state. "Must be unchecked" can also include people without an assigned marker. If no value has been stored, the profile field default applies.';
$string['rulechecked'] = 'Must be checked';
$string['ruleunchecked'] = 'Must be unchecked';
$string['adminhelp'] = 'Profile-based policies help';
$string['adminhelptopics'] = 'Help topics';
$string['adminhelpmore'] = 'More in the help panel';
$string['adminhelp_overview'] = 'Set up the policy handler';
$string['adminhelp_overview_help'] = 'The selected site policy handler determines which documents users must answer.';
$string['adminhelp_overview_article'] = '<p>Under "Site administration" > "Users" > "Privacy and policies", select "Profile-based policies" as the "Site policy handler". Define the required profile rules, then create and activate documents under "Manage policies".</p><p>This plugin keeps its own documents and acceptance records. Existing Moodle Policies documents are not imported automatically. Before changing the handler on an established site, prepare the document texts and consider which users will need to respond again. People see the active documents assigned to them. Only documents for "Guests" are public.</p>';
$string['adminhelp_rules'] = 'Administration: profile rules';
$string['adminhelp_rules_help'] = 'A document can apply to one named rule. Users matching several rules receive all their document sets.';
$string['adminhelp_rules_article'] = '<p>"Add rule" creates a named assignment based on a custom profile field. Only administratively locked fields excluded from self-registration are available. These fields must be maintained through trusted administration or integrations.</p><p>Text fields support "Value is not empty" and "Value equals". Checkbox fields offer "Must be checked" and "Must be unchecked". An absent checkbox value uses the field default; an explicitly empty value counts as unchecked. "Must be unchecked" can therefore include users without a stored marker.</p><p>Documents assigned to "Common" apply to everyone in their configured audience. Matching multiple rules combines their documents. Rules grant no course permissions. A rule referenced by any document version, including an archived version, cannot be deleted. Unused deleted rule IDs are not reused.</p>';
$string['adminhelp_documents'] = 'Documents and versions';
$string['adminhelp_documents_help'] = 'A new active version can require users to respond again. Changes to a published assignment need a new version.';
$string['adminhelp_documents_article'] = '<p>"Manage policies" lists documents and their draft, active and archived versions. Set the audience and assignment for each version. Check the audience before activating a version. Only "Guests" with "Common" allows public access. "All users" requires login. After a profile change, people can still read the exact versions they accepted or declined in their agreement history.</p><p>A compulsory document requires acceptance. An optional document requires an explicit accept or decline response before site access is considered complete. Custom confirmation wording should describe the action accurately, for example acknowledging information or giving consent.</p><p>The assignment of a published version is preserved. Changing the audience or rule requires a new version. Profile changes and newly applicable versions are checked again on authenticated browser requests. Administrators and technical webservice requests retain Moodle\'s documented handler exceptions.</p>';
$string['adminhelp_evidence'] = 'Acceptance records and retention';
$string['adminhelp_evidence_help'] = 'Acceptance history records the actual response and the assignment rules used at that time.';
$string['adminhelp_evidence_article'] = '<p>Agreement records contain the user, document version, response, actor, language and timestamps. The assignment snapshot stores rule names, conditions and matched groups, without copying individual profile values. A later profile change preserves earlier genuine responses.</p><p>Viewing reports and accepting on behalf of someone else require separate capabilities. On-behalf actions must describe how the response was obtained. Privacy exports include the evidence. As in Moodle Policies, the privacy deletion callbacks retain agreement evidence; the site operator must define its retention procedure.</p>';
$string['rulecheckboxerror'] = 'For this checkbox, select "Must be checked" or "Must be unchecked".';
$string['rulevalueunused'] = '"Value is not empty" does not use a comparison value.';
