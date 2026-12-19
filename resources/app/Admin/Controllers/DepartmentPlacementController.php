<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Departmentplacement;
use App\Models\Department;

class DepartmentPlacementController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Placement';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Departmentplacement);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('title', __('Title'));
         $grid->column('deparmentsSelected', __('Deparment'))->select(Department::pluck('mainTitle','id')->toArray());
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

           $grid->filter(function($filter)
           {
              $filter->disableIdFilter();
             $filter->equal('deparmentsSelected', __('Deparment Selected'))->select(Department::pluck('mainTitle','id')->toArray());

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
        $show = new Show(Departmentplacement::findOrFail($id));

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
        $form = new Form(new Departmentplacement);

        $form->display('id', __('ID'));
        
        $form->text('title','Tab Label');

        // ->where('status','=','1')
        $galleryTab_options = Department::all()->pluck('mainTitle', 'id')->toArray();
        $form->select('deparmentsSelected','Department')->options($galleryTab_options);
        $form->multipleImage('image', 'Image')->removable()->move('event');
        $form->ckeditor('content','Description');
        $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        return $form;
    }
}
