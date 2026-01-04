<?php
namespace Back\Controller;
use Think\Controller;
class FenGerenController extends CommController {
	public function _initialize(){
		// parent::_initialize();
	}


	function fenrun($uid, $vip_type, $feiyong){
		// print_r($_POST);
		$new_vip_type = $vip_type;

		$cur_user = M('User')->find($uid);
		$arr = M('User')->where(['my_invite_code'=>$cur_user['from_invite_code']])->order('id asc')->select();

		//当前用户的所有父级用户
		$users = $this->getParents($arr);
		//当前用户追加到父级首部，第一项为当前用户
		// array_unshift($users, $cur_user);
		// print_r($users);
		// die;
		//>1表示有父级，第一项为自身
		if(count($users)>1){
				//temp记录对比vip_type的值，记录要更新的值，和父级中的vip_type对比，使其值 从小到大排列，其中包含平级，第一项为自已更新后的值
			$temp[] = $users[0]['vip_type'];
			foreach($users as $k=>$v){
				if($v['vip_type'] >= max($temp)){
						//temp第0项为自己值
					$temp[] = $v['vip_type'];
						//temp_v因大于0项记录，所以不含第0项，全部为父级中符合条件的键值关系,从小到大排列，其中包含平级
					$temp_v[$k]= $v;
						//vip_type的键值对应
					$temp_k[$k] = $v['vip_type'];
				}
			}

				// temp为临时对比存放
				// print_r($temp);

				//temp_v为筛选后的整体键值对应
				// print_r($temp_v);

				// temp_k为筛选后的vip_type键值对应
				// print_r($temp_k);

				//$temp_k为父级中vip_type从小到大排列，包含平级的新数组如vip_type分别为：2,3,3,3,5
				//之后，决断$temp_k中值如有相同，只保留前两个用来计算平级，其他剔除。如：原数组变为vip_type分别为：2,3,3,5，只保留前两个3
			$aa = [];
			foreach($temp_k as $k=>$v){
				if(in_array($v, $aa)){
					$count = 0;
					foreach($aa as $k2=>$v2){
						if($v2==$v){
							$count++;
						}
					}
						//只留前两个相同数
					if($count<2){
						$aa[$k]=$v;
					}

				}else{
					$aa[$k]=$v;
				}
			}

				//$aa为处理后只留两个相同值的最后结果
				// print_r($aa);
				// die;


				//会员加盟设置表信息
			$lists = M('Setting_jm')->order('id asc')->select();
			$jm = [];
			foreach($lists as $k=>$v){
				$jm[$k+1] = $v;
			}
				 // print_r('<pre />');
				 // print_r($jm);

			$price = $feiyong;

				// print_r($price);


			$bb = [];
			foreach($aa as $k=>$v){
				$bb[$k]['username'] = $temp_v[$k]['username'];
				$bb[$k]['uid'] =  $temp_v[$k]['id'];
				$bb[$k]['vip_type'] = $v;
				$bb[$k]['gryjfh'] = $jm[$v]['gryjfh'];
				$bb[$k]['pjjl'] = $jm[$v]['pjjl'];
				$bb[$k]['cplr'] = $jm[$v]['cplr'];
			}

				//$bb中含有键值对应关系，重新捋顺成0,1,2,3....且保留的对应用户的键值为$cc
				// print_r($bb);
			$cc = [];
			foreach($bb as $k=>$v){
				$v['init_key'] = $k;
				$cc[]= $v;
			}

				// print_r($cc);
				// die;

			if($cc){
				foreach($cc as $k=>$v){
					//直推奖励
					$cc[$k]['ztjl_total'] = 0;
					//级差奖励
					$cc[$k]['jcjl_total'] = 0;
					//个人业绩
					$cc[$k]['gryj_total'] = 0;
					//平级奖励
					$cc[$k]['pjjl_total'] = 0;
					// 平级推荐奖
					$cc[$k]['pjjl_tj_total'] = 0;
					//平级产品差
					$cc[$k]['pjjl_cpc_total'] = 0;
					//小推大奖励
					$cc[$k]['xtd_total'] = 0;

						//后一个跟前一个比,$i用于计数，因为此时的$k是真实的键值对应，不是按0,1,2,3...的顺序
					if($k==0){
						//第一个父级有直推奖励
						$cc[$k]['ztjl_total'] = $cc[$k]['cplr']/100 * $price;
						//第一个父级个人业绩
						$cc[$k]['gryj_total'] = $cc[$k]['gryjfh']/100 * $price;
					}else{
						//表示平级
						if($cc[$k]['vip_type']==$cc[$k-1]['vip_type']){
							//只发生在第二个父级，如果第二个父级和第一个父是平级，那么平级奖中多一个“平级推荐奖”，值为上一个“直推奖”×产品利润百分比
							if($k==1){
								//这里判断当前初始键值减去前一个的初始键值==1，表示之前是挨着的
								if($cc[$k]['init_key']-$cc[$k-1]['init_key'] == 1){
									//平级推荐奖
									$cc[$k]['pjjl_tj_total'] = $cc[$k-1]['ztjl_total'] * $cc[$k]['pjjl']/100;

								}
							}
							//如果平级，只有平级奖励，当前初始键值减去前一个的初始键值==1，表示之前是挨着的
							if($cc[$k]['init_key']-$cc[$k-1]['init_key'] == 1){
								$cc[$k]['pjjl_total'] = $cc[$k]['pjjl']/100*$cc[$k-1]['gryj_total'];
								//平级产品差
								$cc[$k]['pjjl_cpc_total'] = $cc[$k-1]['jcjl_total'] * $cc[$k]['pjjl']/100;
							}
						}else{
							//不平级计算个人业绩，没有平级奖励
							$cc[$k]['gryj_total'] = ($cc[$k]['gryjfh'] - $cc[$k-1]['gryjfh'])/100 * $price;
							//级差奖励
							$cc[$k]['jcjl_total'] = ($cc[$k]['cplr'] - $cc[$k-1]['cplr'])/100 * $price;
						}
					}
				}

				// print_r($cc);
				// die;

				// -------------------------------------小推大start-----------------------------
				//再跑一遍，计算"小推大"，只要有“个人业绩”或“级差奖励”(即大于0)，
				//并且原始users中和他紧领的后一个级别如果比其小，则有一个“小推大”的奖励
				foreach($cc as $k=>$v){
					$gryj = 0;
					$jcjl = 0;
					//users中紧邻其下一个对应级别
					$next_jb = $users[$v['init_key']+1]['vip_type'];
					//user中紧邻其下一个级别对应的平级奖励的百分比
					$rate = $jm[$next_jb]['pjjl']/100;
					// print_r($users[$v['init_key']+1]);
					if($cc[$k]['gryj_total'] >0 && $next_jb<$v['vip_type']){
						//user中紧邻其下一个的个人业绩=他本人的个人业绩*下一个级别对应的平级奖励的百分比
						$gryj = $cc[$k]['gryj_total'] * $rate;
					}

					if($cc[$k]['jcjl_total'] >0  && $next_jb<$v['vip_type']){
						$jcjl =  $cc[$k]['jcjl_total'] * $rate;
					}
					//小推大奖励
					$users[$v['init_key']+1]['xtd_total'] = $gryj + $jcjl;
				}


				// print_r($users);
				// die;

				//跑一遍users，筛选出小推大
				foreach($users as $k=>$v){
					if($v['xtd_total']>0){
						M('User')->where(['id'=>$v['uid']])->setInc('balance', $v['xtd_total']);
						M('Bonus_flow') ->add([
							'amount'=>$v['xtd_total'],
							'add_time'=>time(),
							'uid'=>$v['id'],
							'desc'=>'小推大奖励，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
							'amount_type'=>'+',
							'buy_type'=>'后台会员购买',
							'pay_type'=>'后台会员设定',
							]);
					}
				}
				// -------------------------------------小推大end-----------------------------


				//加入余额
				foreach($cc as $k=>$v){
					//平级产品差
					if($v['pjjl_cpc_total']>0){
						M('User')->where(['id'=>$v['uid']])->setInc('balance', $v['pjjl_cpc_total']);
						M('Bonus_flow') ->add([
							'amount'=>$v['pjjl_cpc_total'],
							'add_time'=>time(),
							'uid'=>$v['uid'],
							'desc'=>'平级产品差，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
							'amount_type'=>'+',
							'buy_type'=>'后台会员购买',
							'pay_type'=>'后台会员设定',
							]);
					}


					//级差奖励
					if($v['jcjl_total']>0){
						M('User')->where(['id'=>$v['uid']])->setInc('balance', $v['jcjl_total']);
						M('Bonus_flow') ->add([
							'amount'=>$v['jcjl_total'],
							'add_time'=>time(),
							'uid'=>$v['uid'],
							'desc'=>'级差奖励，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
							'amount_type'=>'+',
							'buy_type'=>'后台会员购买',
							'pay_type'=>'后台会员设定',
							]);
					}

					//直推奖励
					if($v['ztjl_total']>0){
						M('User')->where(['id'=>$v['uid']])->setInc('balance', $v['ztjl_total']);
						M('Bonus_flow') ->add([
							'amount'=>$v['ztjl_total'],
							'add_time'=>time(),
							'uid'=>$v['uid'],
							'desc'=>'直推奖，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
							'amount_type'=>'+',
							'buy_type'=>'后台会员购买',
							'pay_type'=>'后台会员设定',
							]);
					}

					//个人业绩奖励
					if($v['gryj_total']>0){
						M('User')->where(['id'=>$v['uid']])->setInc('balance', $v['gryj_total']);
						M('Bonus_flow') ->add([
							'amount'=>$v['gryj_total'],
							'add_time'=>time(),
							'uid'=>$v['uid'],
							'desc'=>'个人业绩，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
							'amount_type'=>'+',
							'buy_type'=>'后台会员购买',
							'pay_type'=>'后台会员设定',
							]);
					}

					//平级奖励
					if($v['pjjl_total']>0){
						M('User')->where(['id'=>$v['uid']])->setInc('balance', $v['pjjl_total']);
						M('Bonus_flow') ->add([
							'amount'=>$v['pjjl_total'],
							'add_time'=>time(),
							'uid'=>$v['uid'],
							'desc'=>'平级奖励，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
							'amount_type'=>'+',
							'buy_type'=>'后台会员购买',
							'pay_type'=>'后台会员设定',
							]);
					}

					//平级推荐奖
					if($v['pjjl_tj_total']>0){
						M('User')->where(['id'=>$v['uid']])->setInc('balance', $v['pjjl_tj_total']);
						M('Bonus_flow') ->add([
							'amount'=>$v['pjjl_tj_total'],
							'add_time'=>time(),
							'uid'=>$v['uid'],
							'desc'=>'平级推荐奖，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
							'amount_type'=>'+',
							'buy_type'=>'后台会员购买',
							'pay_type'=>'后台会员设定',
							]);
					}
				}
			}
		}
	}



	function getParents($arr){
		$temp = [];
		foreach($arr as $k=>$v){
			$temp[] = $v;
			$child = M('User')->where(['my_invite_code'=>$v['from_invite_code']])->order('id asc')->select();
			//合并数组以得到最终结果
			$temp = array_merge($temp,$this->getParents($child));
		}
		return $temp;
	}



}