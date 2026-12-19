<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Affiliations;
use App\Models\Affiliationsspdf;
class AffiliationsController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Affiliations';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Affiliations);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('order', __('Order'))->editable();
        $grid->column('title', __('Title'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

       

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
        $show = new Show(Affiliations::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('title', __('Title'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Affiliations);

       

            $form->display('id', __('ID'));
            $form->text('title', __('Title'));
            $form->text('link', __('Link'));
            $form->number('order','Order');
            // $form->table('pdfFile', 'Pdf File', function ($table) {
            //     $table->text('pdfTitle');
            //       $table->file('pdf')->move('affiliations')->removable();;
            // });
            
            $form->hasMany('affiliationsspdf', function (Form\NestedForm $form) {
              $form->text('title');
               $form->text('link');
              $form->file('pdfFile')->move('affiliations')->removable();
             
              });
            
             $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));

      
        return $form;
    }
}
