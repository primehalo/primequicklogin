<?php
/**
*
* Prime Quick Login extension for the phpBB Forum Software package.
*
* @copyright (c) 2018 Ken F. Innes IV <https://www.absoluteanime.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace primehalo\primequicklogin\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
* Event listener
*/
class listener implements EventSubscriberInterface
{
	/**
	* Service Containers
	*/
	protected $template;
	protected $user;
	protected $config;
	protected $request;
	protected $root_path;
	protected $php_ext;

	/**
	* Constructor
	*
	* @param \phpbb\config\config		$config		Config object
	* @param \phpbb\request\request		$request	Request object
	* @param \phpbb\template\template 	$template	Template object
	* @param \phpbb\user				$user		User object
	* @param $root_path					$root_path	phpBB root path
	* @param $phpExt					$phpExt		php file extension
	*/
	public function __construct(
		\phpbb\config\config $config,
		\phpbb\request\request $request,
		\phpbb\template\template $template,
		\phpbb\user $user,
		$root_path,
		$phpExt)
	{
		$this->template		= $template;
		$this->user			= $user;
		$this->config		= $config;
		$this->request		= $request;
		$this->root_path	= $root_path;
		$this->php_ext		= $phpExt;
	}

	/**
	* Assign functions defined in this class to event listeners in the core
	*
	* @static
	* @access public
	*/
	static public function getSubscribedEvents()
	{
		return array(
			'core.page_header_after'				=> 'page_header_after',
		);
	}

	/**
	* Create the needed template variables for the quick login form
	*
	* @param object $event The event object
	* @return null
	* @access public
	*/
	public function page_header_after($event)
	{
		$user_id = $this->user->data['user_id'];

		// Don't show the quick login when the page already shows a full login form: any page that called
		// login_box() (ucp.php?mode=login, or a guest viewing a profile, replying, etc.), plus the OAuth
		// account-linking page. On ucp.php?mode=login our form would also lose the page the user was trying
		// to reach, since it would redirect back to the login page and from there to the index.
		$is_login_page = (method_exists($this->template, 'retrieve_var') && $this->template->retrieve_var('S_DISPLAY_FULL_LOGIN'))
			|| ($this->user->page['page_name'] == "ucp.{$this->php_ext}" && $this->request->variable('mode', '') == 'login_link');

		if ($user_id == ANONYMOUS && !$is_login_page)
		{
			$this->user->add_lang_ext('primehalo/primequicklogin', 'primequicklogin');

			// $user->page['page'] is relative to the phpBB root (includes page_dir and app.php routes), which is
			// what ucp.php needs; core's build_url() is relative to the current page and breaks on routes.
			$redirect = '&amp;redirect=' . urlencode($this->user->page['page']);
			$this->template->assign_var('S_PRIME_QUICK_LOGIN', append_sid("{$this->root_path}ucp.{$this->php_ext}", 'mode=login' .  $redirect));

			// Since phpBB 3.2.6 login_box() requires the "login" form token. Core's S_FORM_TOKEN_LOGIN can't be
			// used because page_header() moves it into S_LOGIN_REDIRECT and empties it, so add our own copy.
			if (phpbb_version_compare($this->config['version'], '3.2.6', '>='))
			{
				add_form_key('login', '_PRIME_QUICK_LOGIN');
			}
			if ($this->config['allow_autologin'])
			{
				$this->template->assign_var('S_PRIME_QUICK_LOGIN_AUTO', true);
			}
		}
	}
}
