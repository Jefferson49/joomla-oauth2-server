<?php
/**
 * @package    miniOrange
 * @subpackage Plugins
 * @license    GNU/GPLv3
 * @copyright  http://miniorange.com/usecases/miniOrange_User_Agreement.pdf
 *
 * Extended by:
 * @subpackage joomla-oauth2-server
 * @link       https://github.com/Jefferson49/Joomla-OAuth2-Server
 * @author     Jefferson49
 * @copyright  Copyright (c) 2026 Jefferson49
 * @license    GNU/GPL v3.0
 */

// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;

jimport( 'joomla.plugin.plugin' );
jimport('oauth2serverlib.utility.OAuth2ServerUtility');
if(!defined('DS')) define('DS', DIRECTORY_SEPARATOR);

class plgUserOauth2server extends CMSPlugin
{
	/**
	 * This method should handle any authentication and report back to the subject
	 *
	 *
	 * @access    public
	 * @param     array     $options        Array of extra options
	 * @return    boolean
	 */

	public function onUserAfterLogin($options) {

		$app = Factory::getApplication();
		$authorize_uri = $app->getSession()->get(OAuth2ServerUtility::SESSION_AUTHORIZE_URI, '');
		$cookie = $app->input->cookie->getArray();

		if ($app->isClient('site') && isset($cookie[OAuth2ServerUtility::RESPONSE_PARAMS])
			&& $authorize_uri !== '' && Uri::isInternal($authorize_uri)) {
			$app->redirect($authorize_uri);
		}
	}
}