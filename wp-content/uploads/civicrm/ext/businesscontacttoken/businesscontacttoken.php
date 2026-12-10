<?php

require_once 'businesscontacttoken.civix.php';
// phpcs:disable
use CRM_Businesscontacttoken_ExtensionUtil as E;
// phpcs:enable

/**
 * Implements hook_civicrm_config().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_config/
 */
function businesscontacttoken_civicrm_config(&$config): void {
  _businesscontacttoken_civix_civicrm_config($config);
  // Register the token listeners at runtime rather than in the cached service
  // container, so they work as soon as the extension is enabled.
  if (isset(Civi::$statics[__FUNCTION__])) {
    return;
  }
  Civi::$statics[__FUNCTION__] = TRUE;
  Civi::dispatcher()->addListener('civi.token.list', 'businesscontacttoken_register_token');
  Civi::dispatcher()->addListener('civi.token.eval', 'businesscontacttoken_evaluate_token');
}

/**
 * Implements hook_civicrm_install().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_install
 */
function businesscontacttoken_civicrm_install(): void {
  _businesscontacttoken_civix_civicrm_install();
}

/**
 * Implements hook_civicrm_enable().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_enable
 */
function businesscontacttoken_civicrm_enable(): void {
  _businesscontacttoken_civix_civicrm_enable();
}

function businesscontacttoken_register_token(\Civi\Token\Event\TokenRegisterEvent $e) {
  $context = $e->getTokenProcessor()->context;
  if (in_array('contactId', $context['schema'] ?? [])) {
    $e->entity(CRM_Businesscontacttoken_Token::TOKEN)
      ->register('contact_id', E::ts('Update Business Links'));
  }
}

function businesscontacttoken_evaluate_token(\Civi\Token\Event\TokenValueEvent $e) {
  // Skip the per-recipient lookups unless the message uses the token.
  $messageTokens = $e->getTokenProcessor()->getMessageTokens();
  if (!in_array('contact_id', $messageTokens[CRM_Businesscontacttoken_Token::TOKEN] ?? [])) {
    return;
  }
  foreach ($e->getRows() as $row) {
    $contactId = $row->context['contactId'] ?? NULL;
    if (empty($contactId)) {
      continue;
    }
    $row->format('text/html');
    $row->tokens(CRM_Businesscontacttoken_Token::TOKEN, 'contact_id', CRM_Businesscontacttoken_Token::businessFormLinks((int) $contactId));
  }
}
