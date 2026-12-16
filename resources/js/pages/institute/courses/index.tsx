import React from 'react';
import InstituteLayout from '../../../layouts/institute-layout';
import { Head, Link, useForm } from '@inertiajs/react';
import instituteRoutes from '@/routes/institute';

export default function Index({ courses }: { courses: any }) {
    const { delete: destroy } = useForm();
    const institute = window.location.pathname.split('/')[2];

    const handleDelete = (id: number) => {
        if (confirm('Are you sure you want to delete this course?')) {
            destroy(`/institutes/${institute}/delete-course`);
        }
    };

    return (
        <InstituteLayout>
            <Head title="Courses" />
            <div className="flex justify-between items-center mb-6">
                <h2 className="text-2xl font-semibold">Courses</h2>
                <Link href={`/institutes/${institute}/add-course`} className="bg-indigo-600 text-white px-4 py-2 rounded">
                    Add Course
                </Link>
            </div>
            
            <div className="bg-white shadow rounded-lg overflow-hidden">
                <table className="min-w-full divide-y divide-gray-200">
                    <thead className="bg-gray-50">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="bg-white divide-y divide-gray-200">
                        {courses.data.map((course: any) => (
                            <tr key={course.id}>
                                <td className="px-6 py-4 whitespace-nowrap">{course.title}</td>
                                <td className="px-6 py-4 whitespace-nowrap">{course.price ? `$${course.price}` : 'Free'}</td>
                                <td className="px-6 py-4 whitespace-nowrap">
                                    <span className={`px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${course.status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}`}>
                                        {course.status}
                                    </span>
                                </td>
                                <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <Link href={`/institutes/${institute}/view-course/${course.uuid || course.id}`} className="text-indigo-600 hover:text-indigo-900 mr-4">Edit</Link>
                                    <button onClick={() => handleDelete(course.id)} className="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </InstituteLayout>
    );
}
