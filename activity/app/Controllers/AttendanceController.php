<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\StudentModel;
use App\Models\AttendanceModel;

class AttendanceController extends BaseController
{
    public function add()
    {
        return view('add');
    }

    public function store()
    {
        $student = new StudentModel();

        $student->insert([
            'firstname'=>request()->getPost('firstname'),
            'middlename'=>request()->getPost('middlename'),
            'lastname'=>request()->getPost('lastname'),
        ]);

        return redirect()->back();
    }

    public function list()
    {
        $student = new StudentModel();

        $data['record'] = $student
            ->select('students.id, students.firstname, students.middlename, students.lastname, attendances.status')
            ->join('attendances', 'attendances.student_id = students.id', 'left')
            ->where('attendances.date', date('Y-m-d'))
            ->orWhere('attendances.date IS NULL', null, false)
            ->findAll();

        return view('list', $data);
    }

    public function record()
    {
        $attendance = new AttendanceModel();

        foreach($this->request->getPost('status') as $student_id => $status){
            $attendance->replace([
                'student_id'=> $student_id,
                'date' => date('Y-m-d'),
                'status' => $status,
            ]);
        }

        return redirect()->back();
    }

    public function report()
    {
        $date = $this->request->getGet('date');

        $attendance = new AttendanceModel();

        $data['reports'] = $attendance
            ->select('students.firstname, students.middlename, students.lastname, attendances.status')
            ->join('students', 'students.id = attendances.student_id')
            ->where('date', $date)
            ->findAll();
        
        return view('/report', $data);
    }

    public function edit($id){
        $student = new StudentModel();

        $data['s'] = $student->find($id);

        return view('edit', $data);
    }

    public function update($id){
        $student = new StudentModel();

        $student->update($id, [
            'firstname'=>request()->getPost('firstname'),
            'middlename'=>request()->getPost('middlename'),
            'lastname'=>request()->getPost('lastname'),
        ]);

        return redirect()->back();
    }

    public function delete($id){
        $student = new StudentModel();

        $student->delete($id);

        return redirect()->back();
    }
}
