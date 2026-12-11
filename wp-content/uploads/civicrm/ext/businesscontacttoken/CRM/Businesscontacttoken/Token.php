<?php

class CRM_Businesscontacttoken_Token {
  const TOKEN = 'update_business';

  /**
   * Builds a list of links to the update-business form, one for each member
   * business the contact is an active employee of.
   *
   * @param int $contactId
   * @return string HTML
   */
  public static function businessFormLinks(int $contactId): string {
    $relationships = \Civi\Api4\Relationship::get(FALSE)
      ->addSelect('contact_id_b', 'business.display_name')
      ->addJoin('Contact AS business', 'INNER', ['contact_id_b', '=', 'business.id'])
      ->addWhere('contact_id_a', '=', $contactId)
      ->addWhere('relationship_type_id:name', '=', 'Employee of')
      ->addWhere('is_active', '=', TRUE)
      ->addWhere('business.is_deleted', '=', FALSE)
      ->addWhere('business.contact_sub_type', 'CONTAINS', 'Members_Businesses_')
      ->addOrderBy('business.sort_name')
      ->execute();
    if (!$relationships->count()) {
      return '';
    }

    $checksum = CRM_Contact_BAO_Contact_Utils::generateChecksum($contactId);
    $baseUrl = rtrim(CRM_Utils_System::baseCMSURL(), '/') . '/update-business/';
    $seen = [];
    $list = '<ul>';
    foreach ($relationships as $relationship) {
      $bid = (int) $relationship['contact_id_b'];
      if (isset($seen[$bid])) {
        continue;
      }
      $seen[$bid] = TRUE;
      $url = $baseUrl . '?' . http_build_query(['cid' => $contactId, 'bid' => $bid, 'cs' => $checksum]);
      $list .= '<li><a href="' . htmlspecialchars($url) . '">' . htmlspecialchars($relationship['business.display_name']) . '</a></li>';
    }
    $list .= '</ul>';
    return $list;
  }

}
