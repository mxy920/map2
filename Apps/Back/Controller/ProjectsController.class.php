<?php
namespace Back\Controller;
use Think\Controller;
use Vendor\Unlimit;

class ProjectsController extends CommController {
	public function _initialize(){
			parent::_initialize();
			if(I('get.cid')){
				$this->fenlei = $fenlei;	
			}
			$this->huodong = M('Art')->where(['cat_id'=>708])->field('id, title')->order('order_id desc, id desc')->select();
			
	}

	public function index(){
		$where = '`parentid` = '.I('get.cid');

		if(I('get.key')){
			$where.=' and `name` like "%'.I('get.key').'%"';
		}

		$count =  M('Images')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Images')->where($where)->order('order_id desc,id desc')->limit($page->firstRow.','.$page->listRows)->select();

		$this->lists = $lists;
		$this->display();
	}
	/**
 * 修改项目名
 */
public function updateName(){
    if(!IS_POST){
        $this->ajaxReturn(['code'=>0,'msg'=>'非法请求']);
    }

    $id   = I('post.id', 0, 'intval');
    $name = trim(I('post.name'));

    if(!$id || $name === ''){
        $this->ajaxReturn(['code'=>0,'msg'=>'参数错误']);
    }

    $res = M('Images')->where(['id'=>$id])->save([
        'name' => $name
    ]);

    if($res !== false){
        $this->ajaxReturn(['code'=>1]);
    }else{
        $this->ajaxReturn(['code'=>0,'msg'=>'保存失败']);
    }
}

	public function uploadMaster22(){

        if(!IS_POST) return;
        $name = I('post.name');
        if(empty($_FILES['svg']['tmp_name'])){
            $this->ajaxReturn(['code'=>0,'msg'=>'请选择SVG']);
        }
    
        $info = upload_one($_FILES['svg'], 'svg'); // 你已有上传方法
        if(!$info){
            $this->ajaxReturn(['code'=>0,'msg'=>'上传失败']);
        }
    
        M('Images')->add([
            'name'     => $name,
            'pic'      => $info,
            'parentid' => 0,
            'addtime'  => date('Y-m-d H:i:s'),
            'order_id' => 100
        ]);
    
        $this->ajaxReturn(['code'=>1]);
    }
    public function uploadMaster(){

            if(!IS_POST) return;
        
            $name = I('post.name');
        
            if(empty($_FILES['svg']['tmp_name'])){
                $this->ajaxReturn(['code'=>0,'msg'=>'请选择SVG']);
            }
        
            // 上传主 SVG
            $info = upload_one($_FILES['svg'], 'svg');
            if(!$info){
                $this->ajaxReturn(['code'=>0,'msg'=>'上传失败']);
            }
        
            // 主 SVG 入库
            $parentId = M('Images')->add([
                'name'     => $name,
                'pic'      => $info,
                'parentid' => 0,
                'addtime'  => date('Y-m-d H:i:s'),
                'order_id' => 100
            ]);
        
            // === 自动拆分 ===
            $svgRealPath = realpath('.' . $info);
            split_master_svg($svgRealPath, $parentId);
        
            $this->ajaxReturn(['code'=>1]);
        }

    public function delMaster(){
        $id = I('get.id');
    
        $list = M('Images')->where(['parentid'=>$id])->select();
        foreach($list as $v){
            @unlink('.'.$v['pic']);
        }
        M('Images')->where(['parentid'=>$id])->delete();
    
        $master = M('Images')->find($id);
        @unlink('.'.$master['pic']);
        M('Images')->delete($id);
    
        $this->ajaxReturn(['code'=>1]);
    }
    public function children($pid){
       // $pid = I('get.pid');

        $master = M('Images')->where(['id'=>$pid])->find();
    
        $list = M('Images')
            ->where(['parentid'=>$pid])
            ->order('order_id desc,id desc')
            ->select();
    
        $this->master = $master;
        $this->lists = $list;
        $this->display('children');
    }
    /*
    public function uploadChild(){
        $pid = I('post.parentid');
        $name = I('post.name');
    
        $info = upload_one($_FILES['svg'], 'svg');
    
        M('Images')->add([
            'name'     => $name,
            'pic'      => $info,
            'parentid' => $pid,
            'addtime'  => date('Y-m-d H:i:s'),
            'order_id' => 100
        ]);
    
        $this->ajaxReturn(['code'=>1]);
    }*/
   
    public function delChild(){
        $id = I('get.id');
        $res = M('Images')->find($id);
        @unlink('.'.$res['pic']);
        M('Images')->delete($id);
        $this->ajaxReturn(['code'=>1]);
    }



public function uploadChild(){
    if(!IS_POST){
        $this->ajaxReturn(['code'=>0,'msg'=>'非法请求']);
    }

    $pid  = I('post.parentid',0,'intval');
    $name = trim(I('post.name'));

    if(!$pid){
        $this->ajaxReturn(['code'=>0,'msg'=>'缺少父ID']);
    }

    if(empty($_FILES['svg']['tmp_name'])){
        $this->ajaxReturn(['code'=>0,'msg'=>'请选择SVG']);
    }

    $info = upload_one($_FILES['svg'],'svg');
    if(!$info){
        $this->ajaxReturn(['code'=>0,'msg'=>'上传失败']);
    }

    M('Images')->add([
        'name'     => $name ?: '未命名',
        'pic'      => $info,
        'parentid' => $pid,
        'addtime'  => date('Y-m-d H:i:s'),
        'order_id' => 100
    ]);

    $this->ajaxReturn(['code'=>1]);
}


	
	public function add(){
	
		$this->display();
	}
	
	public function runAdd(){

	
	}


	function picDel(){

		$res = M('Images')->find(I('get.id'));
		//删除图片
		if($res['pic']!=''){
			@unlink(realpath('.').'/Attached/'.$res['pic']);	
		}
		
		 M('Images')->delete(I('get.id'));

		 $ret_lists = M('Images')->where(array('id'=>$_GET['id']))->order('id asc')->select();



		 $retArr = array(
			'code'=> 1,
			'ret_lists' => $ret_lists
		);

		 echo(json_encode($retArr));


	}
	

	
	public function edit(){
		

		$this->display();
	}
	
	public function runEdit(){

		$x= [I('post.sheng_uid'), I('post.shi_uid'), I('post.qu_uid'), I('post.xiang_uid')];
		foreach($x as $k=>$v){
			if($v!=''){
				$x2[]=$v;
			}
		}

		if(count($x2) != count(array_unique($x2))){
			die(json_encode(['code'=>0,'msg'=>'代理设置不能相同']));
		}

		$a = M('Xiangce');
		if($a->create()){
			$a->add_time =I('post.pub_date') == '' ? time() :  strtotime(I('post.pub_date'));
			//$a->pub_date = strtotime(I('post.pub_date'));
			$a->content = $_POST['content'];
			//颜色|价格|库存@颜色|价格|库存@颜色|价格|库存
			if(I('post.color')){
				$str = '';
				foreach(I('post.color') as $k=>$v){
					$str .=I('post.color')[$k].'|'.I('post.price')[$k].'|'.I('post.price_shichang')[$k].'|'.I('post.price_chengben')[$k].'@';
				}

				$a->shuxing = substr($str, 0, -1);
			}

			$a->save();
			die(json_encode(array('code'=>1)));
		}
	}
	
	
	public function del(){
		$res = M('Xiangce')->find(I('get.id'));
		//删除图片
		if($res['thumbs']!=''){
			@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		}
		
		if(M('Xiangce')->delete(I('get.id'))){
			die(json_encode(array('code'=>1)));
		}
	}
	
	
	public function runOrder(){
		M('Xiangce')->where(array('id'=>I('get.id')))->save(array('order_id'=>I('get.order_id')));	
		die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
	}


	function runShouqin(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res['is_shouqin']==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_shouqin'=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_shouqin'=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}


	function runNew(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res['is_new']==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_new'=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_new'=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}


	

	function runLayer(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res[I('get.flag')]==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array(I('get.flag')=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array(I('get.flag')=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}

	function runRecom(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res['is_recom']==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_recom'=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_recom'=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}

	function runRoll(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res['is_roll']==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_roll'=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_roll'=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}

}