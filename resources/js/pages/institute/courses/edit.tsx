import React from 'react';
import InstituteLayout from '../../../layouts/institute-layout';
import { Head, useForm } from '@inertiajs/react';

export default function Edit({ course }: { course: any }) {
    const { data, setData, put, processing, errors } = useForm({
        title: course.title,
        price: course.price || '',
        status: course.status,
        description: course.description || '',
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        put(route('institute.courses.update', { institute: window.location.pathname.split('/')[2], course: course.id }));
    };

    return (
        <InstituteLayout>
            <Head title="Edit Course" />
            <h2 className="text-2xl font-semibold mb-6">Edit Course</h2>
            
            <div className="bg-white shadow rounded-lg p-6 max-w-2xl">
                <form onSubmit={submit}>
                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700">Title</label>
                        <input type="text" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" value={data.title} onChange={e => setData('title', e.target.value)} />
                        {errors.title && <div className="text-red-500 text-sm">{errors.title}</div>}
                    </div>

                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700">Description</label>
                        <textarea className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" rows={4} value={data.description} onChange={e => setData('description', e.target.value)}></textarea>
                        {errors.description && <div className="text-red-500 text-sm">{errors.description}</div>}
                    </div>

                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700">Price</label>
                        <input type="number" step="0.01" className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" value={data.price} onChange={e => setData('price', e.target.value)} />
                        {errors.price && <div className="text-red-500 text-sm">{errors.price}</div>}
                    </div>

                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700">Status</label>
                        <select className="mt-1 block w-full rounded-md border-gray-300 shadow-sm border p-2" value={data.status} onChange={e => setData('status', e.target.value)}>
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                        {errors.status && <div className="text-red-500 text-sm">{errors.status}</div>}
                    </div>

                    <button type="submit" disabled={processing} className="bg-indigo-600 text-white px-4 py-2 rounded">
                        Update Course
                    </button>
                </form>
            </div>
        </InstituteLayout>
    );
}
