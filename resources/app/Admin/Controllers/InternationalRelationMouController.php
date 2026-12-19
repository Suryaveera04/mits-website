<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Internationalrelationmou;

class InternationalRelationMouController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Mou';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Internationalrelationmou);

        $grid->column('id', __('ID'))->sortable();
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
        $show = new Show(Internationalrelationmou::findOrFail($id));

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
        $form = new Form(new Internationalrelationmou);

               
                 $form->text('title', __('Title'));
                 $form->ckeditor('content', __('Content'));
            $form->table('listOfLinks', 'Important Links', function ($table) {
                 $table->text('title');
                 $table->text('url');
            });
            
             $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));

       
         

        return $form;
    }
}
