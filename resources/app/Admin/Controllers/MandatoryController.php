<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Mandatory;


class MandatoryController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Mandatory';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Mandatory);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('order', __('Order'))->editable();
        $grid->column('title', __('Title'));
        
       

        return $grid;
    }

    /**
     * Make a show builder.
     *
     * @param mixed   $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(Mandatory::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('title', __('Title'));
       
       

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
          $form = new Form(new Mandatory);
                 
             $form->text('title',' Title');
              $form->text('link',' Link');  
               $form->file('pdfFile','Pdf File')->move('mandatory')->removable();
               $form->number('order','Order');
           $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

          
        
            
        return $form;
    }
}
