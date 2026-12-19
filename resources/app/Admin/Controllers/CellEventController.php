<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Cellevent;

class CellEventController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = ' Events';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Cellevent);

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
        $show = new Show(Cellevent::findOrFail($id));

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
        $form = new Form(new Cellevent);

        $form->display('id', __('ID'));
        $form->text('title', __('Title'));
    //   $form->date('eventYear', __('Year'))->format('YYYY');
        $form->date('eventDate', __('Date'))->format('DD-MM-YYYY');
        $form->image('image','Event Image')->move('upcomingevents')->removable();
         $form->text('link', __('Pdf Link'));
        $form->file('pdf','Event PDF')->move('upcomingevents')->removable();
        $form->timeRange('startTime', 'endTime', 'Time Range');
        $form->text('location', __('Location'));
        $form->ckeditor('eventDescription', __('Description'));
        $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        return $form;
    }
}
