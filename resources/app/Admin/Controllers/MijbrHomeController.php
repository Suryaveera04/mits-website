<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

use App\Models\Mijbrhome;

class MijbrHomeController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'MIJBR Home';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Mijbrhome);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('title', __('Title'));
      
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
        $show = new Show(Mijbrhome::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('title', __('Title'));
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
        $form = new Form(new Mijbrhome);

         $form->display('id', __('ID'));
        $form->text('banner_heading', __('Banner heading'));
        $form->image('banner_image', __('Banner Image'))->move('mijbr')->removable();
        $form->divider('Home page');
        $form->text('title','Title');
        $form->image('image', __('Right Side Image'))->move('mijbr')->removable();
        $form->ckeditor('content','Content');

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/mijbr/'.$form->model()->id.'/edit');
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
