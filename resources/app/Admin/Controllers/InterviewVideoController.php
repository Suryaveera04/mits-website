<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Interviewvideo;

class InterviewVideoController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Interview video';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Interviewvideo);

        $grid->column('id', __('ID'))->sortable();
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
        $show = new Show(Interviewvideo::findOrFail($id));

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
        $form = new Form(new Interviewvideo);


            $form->text('heading', __('Heading'));
            $form->image('int_video_bg', __('Video Thumbnail Banner'))->move('interviews')->removable();
            $form->text('int_video_link', __('Video Link'));
            $form->select('category','Category')->options([1 => 'Aptitude Short-cuts and Speed Maths', 0 => 'communication skills and Verbal Ability']);
             $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));
      

        return $form;
    }
}
