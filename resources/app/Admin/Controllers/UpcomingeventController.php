<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Upcomingevent;

class UpcomingeventController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Upcoming Events';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Upcomingevent);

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
        $show = new Show(Upcomingevent::findOrFail($id));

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
        $form = new Form(new Upcomingevent);

        $form->display('id', __('ID'));
        
        $form->text('title', __('Title'));

        $states = [
            'on'  => ['value' => 1, 'text' => 'Yes', 'color' => 'success'],
            'off' => ['value' => 0, 'text' => 'No', 'color' => 'danger'],
        ];
        
        $form->switch('showOnHomePage', __('Show This Event On Home Page Upcoming Events Section?'))->states($states);

        $form->date('eventDate', __('Date'))->format('YYYY-MM-DD');
        $form->image('image','Event Image')->move('upcomingevents')->removable();
       
        $form->timeRange('startTime', 'endTime', 'Time Range');
        $form->text('location', __('Location'));
        $form->ckeditor('eventDescription', __('Description'));
         $form->divider('Read More Pdf and Link');
        $form->file('pdf','Event PDF')->move('upcomingevents')->removable();
        $form->text('link', __('link'));
        $form->divider('Registration Link');
        $form->text('registration_link', __('Registration Link'));
        $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));
         $form->number('order','Order');

        return $form;
    }
}
