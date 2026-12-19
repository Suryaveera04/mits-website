<?php
namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\ContactData;

class ContactDetailsController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Contact';

    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new ContactData);
        $grid->column('id', __('ID'))->sortable();
        $grid->column('name', __('Name'));
        $grid->column('email', __('Email'));
        $grid->column('subject', __('Subject'));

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

        $show = new Show(ContactData::findOrFail($id));
        $show->field('id', __('ID'));
        $show->field('name', __('Title'));

        return $show;

    }

    /**

     * Make a form builder.

     *

     * @return Form

     */

    protected function form()

    {

          $form = new Form(new ContactData);
     
             $form->text('name','Name');
             $form->text('email','Email');
             $form->text('subject','Subject');
             $form->text('message','Message');
         
        return $form;

    }

}

