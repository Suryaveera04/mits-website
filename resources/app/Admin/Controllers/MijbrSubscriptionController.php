<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Mijbrsubscription;

class MijbrSubscriptionController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Subscription';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Mijbrsubscription);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('heading', __('Title'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

        $grid->disableCreateButton();

        $grid->actions(function ($actions) {
            $actions->disableDelete();
        });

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
        $show = new Show(Mijbrsubscription::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('heading', __('Title'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        $show->panel()->tools(function ($tools) {
            $tools->disableList();
            $tools->disableDelete();
        });

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Mijbrsubscription);

        $form->tab('Subscription Fee', function ($form) {

            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Title'));
            $form->image('banner_image', __('Banner Image'))->move('subscription')->removable();
            $form->text('title',' Title ');
            $form->text('subtitle','Sub Title');
            
            $form->divider('Subscription Rates for INDIAN (In Rupees)');
             $form->table('indian', 'Subscription Rates for INDIAN', function ($table) {
                $table->text('category','Category');
                $table->text('1year','1 Year');
                $table->text('2year','2 Year');
            });
            
             $form->divider('Subscription Rates for  FOREIGN (In US $)');
             $form->table('foreign', 'Subscription Rates for FOREIGN', function ($table) {
               $table->text('category','Category');
                $table->text('1year','1 Year');
                $table->text('2year','2 Year');
            });
            
            $form->divider('Mailing Address');
             $form->ckeditor('address',' Address ');
            $form->text('email','Email');
            $form->text('website','Website');
            
            
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));

        })->tab('Payment Mode', function ($form) {

             $form->text('title_two','Title');
              $form->ckeditor('content','Content');

        
        });
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/subscription/'.$form->model()->id.'/edit');
        });

        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete();
            $tools->disableList();
        });

        $form->disableCreatingCheck(true);
        $form->disableEditingCheck(true);
        $form->disableViewCheck(true);
        $form->disableReset();

        return $form;
    }
}
