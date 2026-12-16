import React from 'react';
import InstituteLayout from '../../../layouts/institute-layout';
import { Head, useForm } from '@inertiajs/react';

export default function Edit({ student }: { student: any }) {
    const { data, setData, put, processing, errors } = useForm({
        name: student.user.name,
        email: student.user.email || '',
        mobile: student.user.mobile,
        student_code: student.student_code,
        status: student.status,
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        put(route('institute.students.update', { institute: window.location.pathname.split('/')[2], student: student.id }));
    };

    return (
        <InstituteLayout>
            <Head title="Edit Student" />
            <h2 className="text-2xl font-semibold mb-6">Edit Student</h2>
            
            <div className="bg-white shadow rounded-lg p-6 max-w-2xl">
                <form onSubmit={submit}>
                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" value={data.name} onChange={e => setData('name', e.target.value)} />
                        {errors.name && <div className="text-red-500 text-sm">{errors.name}</div>}
                    </div>
                    
                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" value={data.email} onChange={e => setData('email', e.target.value)} />
                        {errors.email && <div className="text-red-500 text-sm">{errors.email}</div>}
                    </div>

                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700">Mobile Number</label>
                        <input type="text" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" value={data.mobile} onChange={e => setData('mobile', e.target.value)} />
                        {errors.mobile && <div className="text-red-500 text-sm">{errors.mobile}</div>}
                    </div>

                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700">Student Code</label>
                        <input type="text" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" value={data.student_code} onChange={e => setData('student_code', e.target.value)} />
                        {errors.student_code && <div className="text-red-500 text-sm">{errors.student_code}</div>}
                    </div>

                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700">Status</label>
                        <select className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" value={data.status} onChange={e => setData('status', e.target.value)}>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        {errors.status && <div className="text-red-500 text-sm">{errors.status}</div>}
                    </div>

                    <button type="submit" disabled={processing} className="bg-indigo-600 text-white px-4 py-2 rounded">
                        Update Student
                    </button>
                </form>
            </div>
        </InstituteLayout>
    );
}
