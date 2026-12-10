# businesscontacttoken

![Screenshot](/images/screenshot.png)

Adds the `{update_business.contact_id}` token ("Update Business Links"). For the recipient it renders a list of links, one per member business (contact sub-type `Members_Businesses_`) they are an active "Employee of". Each link opens the WordPress `update-business` form with `cid`, `bid` and a checksum `cs`; the `acf-add-business` plugin rejects links whose checksum is invalid or whose contact is not an employee of the business.

The "Update Business Template" message template on each site uses this token.

The extension is licensed under [AGPL-3.0](LICENSE.txt).

## Requirements

* PHP v7.4+
* CiviCRM 5.78+

## Installation (Web UI)

Learn more about installing CiviCRM extensions in the [CiviCRM Sysadmin Guide](https://docs.civicrm.org/sysadmin/en/latest/customize/extensions/).

## Installation (CLI, Zip)

Sysadmins and developers may download the `.zip` file for this extension and
install it with the command-line tool [cv](https://github.com/civicrm/cv).

```bash
cd <extension-dir>
cv dl businesscontacttoken@https://github.com/FIXME/businesscontacttoken/archive/master.zip
```
or
```bash
cd <extension-dir>
cv dl businesscontacttoken@https://lab.civicrm.org/extensions/businesscontacttoken/-/archive/main/businesscontacttoken-main.zip
```

## Installation (CLI, Git)

Sysadmins and developers may clone the [Git](https://en.wikipedia.org/wiki/Git) repo for this extension and
install it with the command-line tool [cv](https://github.com/civicrm/cv).

```bash
git clone https://github.com/FIXME/businesscontacttoken.git
cv en businesscontacttoken
```
or
```bash
git clone https://lab.civicrm.org/extensions/businesscontacttoken.git
cv en businesscontacttoken
```

## Getting Started

(* FIXME: Where would a new user navigate to get started? What changes would they see? *)

## Known Issues

(* FIXME *)
