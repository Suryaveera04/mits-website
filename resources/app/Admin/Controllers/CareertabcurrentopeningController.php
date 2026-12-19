<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Careertabcurrentopening;

class CareertabcurrentopeningController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Current Openings';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Careertabcurrentopening);

        $grid->column('id', __('ID'))->sortable();
          $grid->column('order', __('Order'))->editable();
        $grid->column('heading', __('Title'));
      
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
        $show = new Show(Careertabcurrentopening::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('heading', __('Title'));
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
        $form = new Form(new Careertabcurrentopening);

        $form->display('id', __('ID'));
        $form->text('heading','Current Opening Name');
        $states = [
            'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
            'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
        ];
        $form->switch('showOnCareerPage', __('Show This Current Opening On Career Page?'))->states($states);
        $form->text('department','Departments');
        $form->text('qualification','Qualification');
        $form->text('experience','Experience ');
        $form->text('salary','Salary ');
        $form->image('image','Image')->move('career')->removable();
        $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
         $form->number('order','Order');
        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        return $form;
    }
}
