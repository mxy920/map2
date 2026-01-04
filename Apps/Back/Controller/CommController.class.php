<?php
namespace Back\Controller;
use Think\Controller;
class CommController extends Controller{
	public function _initialize(){
		if(session('uid_admin')){
			$session_admin =  M('Admin')->find(session('uid_admin'));
			$session_admin['permission'] = unserialize($session_admin['permission']);
			if($session_admin['permission']['setting']!=''){
				$session_admin['setting'] = explode(',', $session_admin['permission']['setting']);
			}
			$this->session_admin = $session_admin;
		}
		// print_r($this->session_admin);
		if(session('?uid_admin')){
			//30分钟
			if((time()- session('login_time_admin'))> 30*60){
				session('uid_admin', null);
				session('login_time_admin', null);
				// $this->redirect('Index/index');
				echo('<script>parent.location.href="'.U('Index/index').'"</script>');
			}else{
				session('login_time_admin', time());
			}
		}else{
			// $this->redirect('Index/index');
			echo('<script>parent.location.href="'.U('Index/index').'"</script>');
		}
		// require('Unlimit.class.php');
		// 产品中心
		$product = M('Cat')->where(array('pid'=>0))->order('order_id desc, id asc')->select();
		foreach($product as $k=>$v){
			$product[$k]['name'] = $v['use_quan'] == 1 ? $product[$k]['name']: $product[$k]['name'];
			$product[$k]['url'] = U('Xiangce/index',array('cid'=>$v['id']));
		}
		
		// 产品中心
		// $x = M('Cat')->where(array('pid'=>0))->order('order_id desc, id asc')->select();
		// foreach($x as $k=>$v){
		// 	$x[$k]['url'] = U('Xiangce/index',array('cid'=>$v['id']));
		// 	$child = M('Cat')->where(['pid'=>$v['id']])->order('order_id desc, id asc')->select();
		// 	foreach($child as $k2=>$v2){
		// 		$child[$k2]['url'] = U('Xiangce/index',array('cid'=>$v2['id']));
		// 	}

		// 	$x[$k]['child'] = $child;
		// }
		/*
		$cat1 = array(
			array(
				'id'=>1,
				'name'=>'线路管理',
				'icon'=>'<i class="fa fa-list-alt" aria-hidden="true"></i>',
				'child'=>$product
			),
		);*/
		$cat1 = array(
			array(
				'id'=>1,
				'name'=>'项目管理',
				'icon'=>'<i class="fa fa-list-alt" aria-hidden="true"></i>',
				'child'=>array(
					array(
						'id'=>702,
					 	'name'=>'项目管理',
						'url'=>U('Projects/index', array('cid'=>0)),
					),
				//     array(
				// 		'id'=>710,
				// 	 	'name'=>'线路管理',
				// 		'url'=>U('User/index', array('cid'=>702)),
				// 	),
				)
			),
		);
		$leftNav = array(
			array(
					'id'=>7,
						'name'=>'内容管理',
						'icon'=>'<i class="fa fa-list-alt" aria-hidden="true"></i>',
						'child'=>array(
							array(
								'id'=>702,
								'name'=>'会员管理',
								'url'=>U('User/index', array('cid'=>702)),
							),
							// array(
							// 	'id'=>703,
							// 	'name'=>'推荐关系',
							// 	// 'url'=>U('User/guanxi', array('cid'=>703)),
							// 	'url'=>U('User/expand', array('cid'=>703)),
							// ),
							// array(
							// 	'id'=>701,
							// 	'name'=>'商品管理',
							// 	'url'=>U('Xiangce/index', array('cid'=>701)),
							// ),
							/*
							array(
								'id'=>704,
								'name'=>'订单管理',
								'url'=>U('Order/index', array('cid'=>704)),
							),
							array(
								'id'=>705,
								'name'=>'留言管理',
								'url'=>U('Msg/index', array('cid'=>705)),
							),
							array(
								'id'=>706,
								'name'=>'行业新闻',
								'url'=>U('Art/index', array('cid'=>706)),
							),
							array(
								'id'=>707,
								'name'=>'关于我们',
								'url'=>U('Art/index', array('cid'=>707)),
							),
							array(
								'id'=>708,
								'name'=>'活动管理',
								'url'=>U('Art/index', array('cid'=>708)),
							),
							array(
								'id'=>709,
								'name'=>'联系我们',
								'url'=>U('Art/index', array('cid'=>709)),
							),*/
							
						)
				),
				array(
					'id'=>3,
						'name'=>'系统设置',
						'icon'=>'<i class="fa fa-cog" aria-hidden="true"></i>',
						'child'=>array(
							/*array(
								'id'=>301,
								'icon'=>'<i class="fa fa-cog" aria-hidden="true"></i>',
								'name'=>'参数设置',
								'url'=>U('Setting/index'),
							),*/
							// array(
							// 	'id'=>311,
							// 	'icon'=>'<i class="fa fa-cog" aria-hidden="true"></i>',
							// 	'name'=>'加盟政策设置',
							// 	'url'=>U('SettingJm/index'),
							// ),
							array(
								'id'=>302,
								'icon'=>'<i class="fa fa-unlock-alt" aria-hidden="true"></i>',
								'name'=>'修改密码',
								'url'=>U('Setting/password'),
							),
							// array(
							// 	'id'=>303,
							// 	'icon'=>'<i class="fa fa-key" aria-hidden="true"></i>',
							// 	'name'=>'权限管理',
							// 	'url'=>U('Permission/index'),
							// ),
							/*
							array(
								'id'=>304,
								'icon'=>'<i class="fa fa-file-image-o" aria-hidden="true"></i>',
								'name'=>'广告管理',
								'url'=>U('Adv/index'),
							),
							array(
								'id'=>305,
								'icon'=>'<i class="fa fa-mars" aria-hidden="true"></i>',
								'name'=>'城市管理',
								'url'=>U('Cat/index'),
							),*/
							// array(
							// 	'id'=>306,
							// 	'icon'=>'<i class="fa fa-refresh" aria-hidden="true"></i>',
							// 	'name'=>'手动释放',
							// 	'url'=>U('Shifang/index'),
							// ),
							// array(
							// 	'id'=>307,
							// 	'icon'=>'<i class="fa fa-files-o" aria-hidden="true"></i>',
							// 	'name'=>'数据备份',
							// 	'url'=>U('Bak/index'),
							// ),
						)
				),
		);
		// print_r($leftNav);
		$this->leftNav = array_merge($cat1, $leftNav);
		// $this->leftNav = array_merge($leftNav);
	}
}
?>