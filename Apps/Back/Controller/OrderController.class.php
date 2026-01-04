<?php
namespace Back\Controller;
use Think\Controller;

class OrderController extends CommController {


	function shanchu(){
		if(I('get.id')){
			M('Order')->delete(I('get.id'));
			redirect($_SERVER['HTTP_REFERER']);
		}
	}

	function runChuli(){
		$o = M('Order');
		$o->create();
		$o->is_chuli = 1;
		$o->save();
		die(json_encode(['code'=>1]));
	}
	function chuli(){
		$this->order = M('Order')->find(I('get.id'));
		$this->display();
	}

	function fahuoAll(){
		if(I('post.id')){
			foreach(I('post.id') as $k=>$v){
				M('Order')->where(['id'=>$v])->save(['send_no'=>'', 'is_send'=>1]);
			}
			die(json_encode(array('code'=>1)));
		}
	}
	
	public function _initialize(){
		parent::_initialize();
		$price_today = M('Order')->where('`is_pay` = 1 and `add_time` >='.strtotime(date('Y-m-d')).' and `add_time` <='.(strtotime(date('Y-m-d'))+24*3600))->sum('price_all');
		$this->price_today = $price_today == '' ? 0 : $price_today;
		
		$this->products = M('Xiangce')->where('id>0')->field('id,title')->select();
	}

	function finish(){
		if(I('get.id')){
			M('Order')->where(['id'=>I('get.id')])->save(['is_finish'=>1]);
			redirect($_SERVER['HTTP_REFERER']);
		}
	}

	function sendOrder(){
		if(I('get.id')){
			M('Order')->where(['id'=>I("get.id")])->save(['send_no'=>I("get.send_no"), 'is_send'=>1]);
			die(json_encode(['code'=>1]));
		}
	}


	function runMemo(){
		$o = M('Order');
		$o->create();
		$o->save();
		die(json_encode(['code'=>1,'msg'=>'操作成功']));
	}


	function memo(){
		$this->res = M('Order')->find(I('get.id'));
		$this->display();
	}

	function edit(){
		$this->order = $order = M('Order')->find(I('get.id'));
		$lists = M('Cart')->where(['order_no'=>$order['order_no']])->order('id desc')->select();
		foreach($lists as $k=>$v){
			$lists[$k]['category_text'] = M('Cat')->where(['id'=>$v['category_id']])->getField('name');
			$lists[$k]['prod'] = M('Xiangce')->find($v['prod_id']);
		}
		$this->lists = $lists;
		$this->display();
	}


	function excel(){
		$where = '`id`>0';
		if(I('get.key')){
			$where .=' and `order_no` like "%'.I('get.key').'%"';
		}


		if(I('get.start_time')){
			$where .=' and `add_time` >='.strtotime(I('get.start_time'));
		}


		if(I('get.end_time')){
			$where .=' and `add_time` <='.(strtotime(I('get.end_time'))+24*3600);
		}

		if(I('get.prod_id')){
			$lists = M('Cart')->where(['prod_id'=>I('get.prod_id'), 'order_no IS NOT NULL AND order_no <> ""'])->field('order_no')->order('id desc')->select();

			if($lists){
				$o = [];
				foreach($lists as $k=>$v){
					$o[]=$v['order_no'];
				}

				if($o){
					$where .= ' and `order_no` in('.implode(',' , $o).')';
				}
			}else{
				$where .=' and `id` < 0';
			}
			
		}


		if(I('get.sta')=='nopay'){
			$where.=' and `is_pay` = 0';
		}

		if(I('get.sta')=='payed'){
			$where.=' and `is_pay` = 1 and `is_send` = 0';
		}

		if(I('get.sta')=='send'){
			$where.=' and `is_send` = 1 and `is_finish` = 0';
		}

		if(I('get.sta')=='finish'){
			$where.=' and `is_finish` = 1';
		}


		if(I('get.sta')=='daitk'){
			$where.=' and `is_chuli` = 0 and `is_tui` = 1';
		}

		if(I('get.sta')=='yestk'){
			$where.=' and `chuli_type` = 1';
		}

		if(I('get.sta')=='notk'){
			$where.=' and `chuli_type` = 2';
		}


		// print_r($where);
		// die;
		$price_all = M('Order')->where($where.' and `is_pay` = 1')->sum('price_all');
		$this->price_all = $price_all == '' ? 0 : $price_all;


		$count =  M('Order')->where($where)->count();
		$page = new \Think\Page($count,1000);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Order')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();

		foreach($lists as $k=>$v){
			$lists[$k]['prod_title']=M('Cart')->where(['order_no'=>$v['order_no']])->getField('title');
			$lists[$k]['user']= M('User')->find($v['uid']);
			$res = M('Address')->where(['uid'=>$v['uid'], 'is_default'=>1])->find();
			$lists[$k]['address_name'] = $res['name'];
			$lists[$k]['address_mobile'] = $res['mobile'];
			$lists[$k]['region_text'] = M('Region_province')->where(['PROVINCE_CODE'=>$res['province']])->getField('short_name')
				. M('Region_city')->where(['CITY_CODE'=>$res['city']])->getField('short_name')
				. M('Region_area')->where(['AREA_CODE'=>$res['area']])->getField('short_name')
				. M('Region_street')->where(['STREET_CODE'=>$res['street']])->getField('short_name')
				.$res['address'];
		}

		//for export excel
		foreach($lists as $k=>$v){
			$lists[$k]['order_no'] = $v['order_no'].'|'.$v['user']['logname'].'('.$v['user']['username'].')';
			$lists[$k]['xiadan_time'] = date('Y-m-d H:i:s', $v['add_time']).'|'.$v['prod_title'];
			$lists[$k]['shouhuo'] =$v['address_name'].$v['address_mobile'].$v['region_text'];
			if($v['is_send'] == 1){
				if($v['is_finish'] == 1){
					$lists[$k]['pay_type'] = '已完成';
				}else{
					$lists[$k]['pay_type'] = '已发货';
				}
			}else if($v['is_pay'] == 1){
				$lists[$k]['pay_type'] = '已支付';
			}else{
				$lists[$k]['pay_type'] = '未支付';
			}
		}


		$indexKey = array('id','order_no','xiadan_time','shouhuo','count_all','price_all','pay_type');       
		//excel表头内容
		$header = array('id'=>'ID','order_no'=>'订单号','xiadan_time'=>'下单时间','shouhuo'=>'收货信息','count_all'=>'总数量','price_all'=>'总金额','pay_type'=>'支付状态');
		array_unshift($lists,$header);//将查询到的订单数据和表头内容合并,构造成数组list
		//toExcel($list,'1',$indexKey,1,true);
		$this->toExcel($lists,'order_'.date('Y-m-d'),$indexKey,1,true);
	}


	function toExcel($list,$filename,$indexKey,$startRow=1,$excel2007=false){  
			//文件引入  
			require_once './Excel/PHPExcel.php';//包含excel入口
			require_once './Excel/PHPExcel/IOFactory.php';
			require_once './Excel/PHPExcel/Writer/Excel2007.php';

			ob_end_clean();
			if(empty($filename)) $filename = time();  
			if( !is_array($indexKey)) return false;  

			$header_arr = array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N','O','P','Q','R','S','T','U','V','W','X','Y','Z');  
			//初始化PHPExcel()  
			$objPHPExcel = new \PHPExcel();  

			//设置保存版本格式  
			if($excel2007){  
					$objWriter = new \PHPExcel_Writer_Excel2007($objPHPExcel);  
					$filename = $filename.'.xlsx';  
			}else{  
					$objWriter = new \PHPExcel_Writer_Excel5($objPHPExcel);  
					$filename = $filename.'.xls';  
			} 

			$bian = 'G';

			//接下来就是写数据到表格里面去  
			$objActSheet = $objPHPExcel->getActiveSheet();  


			//设置某列文本
			$objActSheet->getStyle('A')->getNumberFormat()->setFormatCode(\PHPExcel_Style_NumberFormat::FORMAT_TEXT);

			//加边框
			$styleThinBlackBorderOutline = array(
				'borders' => array(
					'allborders' => array( //设置全部边框
							'style' => \PHPExcel_Style_Border::BORDER_THIN //粗的是thick
					),

				),
			);

			//设置加粗
			$objActSheet->getStyle("A1:".$bian."1")->getFont()->setBold(true);
			//合并单元格
			// $objActSheet->mergeCells('B1:'.$bian.'1');
			//设置边线
			$objActSheet->getStyle( 'A1:'.$bian.(count($list)))->applyFromArray($styleThinBlackBorderOutline);
			//内容自适应
			$objActSheet->getColumnDimension('A')->setAutoSize(true);
			$objActSheet->getColumnDimension('B')->setAutoSize(true);
			$objActSheet->getColumnDimension('C')->setAutoSize(true);

			//设置列宽
			$objActSheet->getColumnDimension('D')->setWidth(18);
			$objActSheet->getColumnDimension('E')->setWidth(18);

			// $objDrawing= new  \PHPExcel_Worksheet_Drawing();
			// $objDrawing->setPath('./Public/images/logo_excel.png');
			// $objDrawing->setHeight(70);//照片高度
			// $objDrawing->setWidth(70); //照片宽度
			// $objDrawing->setOffsetX(10);
			// // $objDrawing->setOffsetY(10);
			// $objDrawing->setCoordinates('A1');
			// $objDrawing->setWorksheet($objActSheet);


			set_time_limit(0);
			ini_set("memory_limit",-1);
			$startRow = 1;  
			foreach ($list as $row) {  
					foreach ($indexKey as $key => $value){  
							//这里是设置单元格的内容  
							$objActSheet->setCellValue($header_arr[$key].$startRow,$row[$value]);
					}
					$startRow++;
			} 


			// 下载这个表格，在浏览器输出  
			header("Pragma: public");  
			header("Expires: 0");  
			header("Cache-Control:must-revalidate, post-check=0, pre-check=0");  
			header("Content-Type:application/force-download");  
			header("Content-Type:application/vnd.ms-execl");  
			header("Content-Type:application/octet-stream");  
			header("Content-Type:application/download");
			header('Content-Disposition:attachment;filename='.$filename.'');  
			header("Content-Transfer-Encoding:binary");  
			$objWriter->save('php://output'); 
			die;
			// $filename = './Attached/'.$filename;
			// $objWriter->save(iconv('utf-8', 'gb2312',$filename)); 
			// $ret['code'] = 1;
			// $ret['content'] = '<a href="'.C('WEB_URL').$filename.'" target="_blank">'.C('WEB_URL').$filename.'</a>';
			// $ret['msg'] = '操作成功';
			// $ret['time'] = date('Y-m-d H:i:s');
			// $ret['url'] = C('WEB_URL').$filename;
			// die(json_encode($ret));
	}


	public function index(){

		$where = '`id`>0 ';
		if(I('get.key')){
			$where .=' and `order_no` like "%'.I('get.key').'%"';
		}


		if(I('get.start_time')){
			$where .=' and `add_time` >='.strtotime(I('get.start_time'));
		}


		if(I('get.end_time')){
			$where .=' and `add_time` <='.(strtotime(I('get.end_time'))+24*3600);
		}

		$count =  M('Order')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Order')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();

		// foreach($lists as $k=>$v){
		// }
		// print_r('<pre />');
		// 		print_r($lists);
		$this->lists =$lists;
		$this->display();	
	}



	
	public function del(){
		$res = M('Order')->find(I('get.id'));
		
		//删除图片
		// if($res['thumbs']!=''){
		// 	@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		// }

		// M('Cart')->where(['order_no'=>$res['order_no']])->delete();
		
		M('Order')->where(['id'=>$res['id']])->save(['is_del'=>1]);
		die(json_encode(['code'=>1, 'msg'=>'操作成功']));
	}
}