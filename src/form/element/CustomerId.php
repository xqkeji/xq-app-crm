<?php
namespace xqkeji\app\crm\form\element;
use xqkeji\form\element\Select;
class CustomerId extends Select
{
	protected $name='customer_id';
	protected $text='客户';
	protected $attrs=[
		'class'=>'form-select',
	];
    protected $template='@row';
	public function beforeRender()
	{
		$model=\xqkeji\mvc\builder\Model::getModel('customer');
		$customer=$model->where('status',1)->order('ordernum')->select();
		$items=$customer->all();
		$rows=[];
		if(!empty($items))
		{
			foreach($items as $item)
			{
				$key=(string)$item->getKey();
				$val=$item->getAttr('name');
				$rows[$key]=$val;
			}
		}
		$this->setItems($rows);
	}
}
