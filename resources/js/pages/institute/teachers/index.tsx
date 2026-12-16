import React from 'react';
import InstituteLayout from '../../../layouts/institute-layout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Index({ teachers }: { teachers: any }) {
    const { delete: destroy } = useForm();

    const handleDelete = (id: number) => {
        if (confirm('Are you sure you want to delete this teacher?')) {
            destroy(route('institute.teachers.destroy', { institute: window.location.pathname.split('/')[2], teacher: id }));
        }
    };

    return (
        <InstituteLayout>
            <Head title="Teachers" />
            <div className="flex justify-between items-center mb-6">
                <h2 className="text-2xl font-semibold">Teachers</h2>
                <Link href={route('institute.teachers.create', { institute: window.location.pathname.split('/')[2] })} className="bg-indigo-600 text-white px-4 py-2 rounded">
                    Add Teacher
                </Link>
            </div>
            
            <div className="bg-white shadow rounded-lg overflow-hidden">
                <table className="min-w-full divide-y divide-gray-200">
                    <thead className="bg-gray-50">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobile</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="bg-white divide-y divide-gray-200">
                        {teachers.data.map((teacher: any) => (
                            <tr key={teacher.id}>
                                <td className="px-6 py-4 whitespace-nowrap">{teacher.user?.name}</td>
                                <td className="px-6 py-4 whitespace-nowrap">{teacher.user?.email}</td>
                                <td className="px-6 py-4 whitespace-nowrap">{teacher.user?.mobile}</td>
                                <td className="px-6 py-4 whitespace-nowrap">
                                    <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${teacher.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`}>
                                        {teacher.status}
                                    </span>
                                </td>
                                <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <Link href={route('institute.teachers.edit', { institute: window.location.pathname.split('/')[2], teacher: teacher.id })} className="text-indigo-600 hover:text-indigo-900 mr-4">Edit</Link>
                                    <button onClick={() => handleDelete(teacher.id)} className="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </InstituteLayout>
    );
}
