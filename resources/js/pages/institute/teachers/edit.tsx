import React from 'react';
import InstituteLayout from '../../../layouts/institute-layout';
import { Head, useForm } from '@inertiajs/react';

export default function Edit({ teacher }: { teacher: any }) {
    const { data, setData, put, processing, errors } = useForm({
        name: teacher.user.name,
        email: teacher.user.email || '',
        mobile: teacher.user.mobile,
        designation: teacher.designation || '',
        bio: teacher.bio || '',
        status: teacher.status,
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        put(route('institute.teachers.update', { institute: window.location.pathname.split('/')[2], teacher: teacher.id }));
    };

    return (
        <InstituteLayout>
            <Head title="Edit Teacher" />
            <h2 className="text-2xl font-semibold mb-6">Edit Teacher</h2>
            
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
                        <label className="block text-sm font-medium text-gray-700">Designation</label>
                        <input type="text" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" value={data.designation} onChange={e => setData('designation', e.target.value)} />
                        {errors.designation && <div className="text-red-500 text-sm">{errors.designation}</div>}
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
                        Update Teacher
                    </button>
                </form>
            </div>
        </InstituteLayout>
    );
}
