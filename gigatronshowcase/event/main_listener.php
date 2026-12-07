<?php
namespace at67\gigatronshowcase\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class main_listener implements EventSubscriberInterface
{
   protected $helper;
   protected $template;
   protected $user;
   protected $auth;

   public function __construct(\phpbb\controller\helper $helper, \phpbb\template\template $template, \phpbb\user $user, \phpbb\auth\auth $auth)
   {
       $this->helper = $helper;
       $this->template = $template;
       $this->user = $user;
       $this->auth = $auth;
   }

   public static function getSubscribedEvents()
   {
       return array(
           'core.page_header' => 'add_page_header_link',
           'core.user_setup_after' => 'members_only_routes',
       );
   }

   public function add_page_header_link($event)
   {
       $this->template->assign_vars(array(
           'U_GIGATRON_SHOWCASE' => $this->helper->route('at67_gigatronshowcase_main'),
       ));
   }

   // Guests and bots get a short plain text 403 on the Gigatron extension routes instead of phpBB's full styled error
   // page, the controllers make the same u_ check, this just answers before phpBB builds a page
   public function members_only_routes($event)
   {
       if (!isset($this->user->page['page_name']) || strpos($this->user->page['page_name'], 'app.php/gigatron') !== 0)
       {
           return;
       }

       if ($this->auth->acl_get('u_'))
       {
           return;
       }

       send_status_line(403, 'Forbidden');
       header('Content-Type: text/plain; charset=UTF-8');
       header('Cache-Control: no-store');
       echo 'Members only, please log in.';
       garbage_collection();
       exit_handler();
   }
}
