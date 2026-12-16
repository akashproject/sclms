import React, { useState } from 'react';
import InstituteLayout from '../../layouts/institute-layout';
import { Head, usePage, router } from '@inertiajs/react';
import { GraduationCap, Users, UserCheck, UserX, Search, Filter, RefreshCw } from 'lucide-react';

export default function Dashboard({ students, filters }: { students?: any, filters?: any }) {
    const { props } = usePage();
    const institute = typeof props.institute === 'string'
        ? props.institute
        : (props.institute as any)?.subdomain || window.location.pathname.split('/')[2];

    const studentList = students?.data || [];
    const totalStudents = students?.total || studentList.length || 0;
    const activeCount = studentList.filter((s: any) => s.status === 'active').length;
    const inactiveCount = studentList.filter((s: any) => s.status === 'inactive').length;

    const [search, setSearch] = useState(filters?.search || '');
    const [status, setStatus] = useState(filters?.status || '');

    const handleFilter = (e: React.FormEvent) => {
        e.preventDefault();
        router.get(
            window.location.pathname,
            { search, status },
            { preserveState: true, replace: true }
        );
    };

    const handleReset = () => {
        setSearch('');
        setStatus('');
        router.get(window.location.pathname, {}, { preserveState: true, replace: true });
    };

    return (
        <InstituteLayout>
            <Head title="Institute Dashboard" />
            <div className="mb-8">
                <h1 className="text-3xl font-bold text-gray-900 tracking-tight">Institute Dashboard</h1>
                <p className="text-gray-500 mt-1">Overview of registered students at your institute.</p>
            </div>

            {/* Students Summary Stats Cards */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div className="rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 p-6 text-white shadow-lg relative overflow-hidden">
                    <div className="absolute -right-4 -top-4 opacity-20">
                        <GraduationCap size={100} />
                    </div>
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-indigo-100 font-medium text-sm uppercase tracking-wider">Total Students</h3>
                        <div className="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                            <Users size={20} className="text-white" />
                        </div>
                    </div>
                    <p className="text-4xl font-bold tracking-tight">{totalStudents}</p>
                </div>

                <div className="rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 p-6 text-white shadow-lg relative overflow-hidden">
                    <div className="absolute -right-4 -top-4 opacity-20">
                        <UserCheck size={100} />
                    </div>
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-emerald-100 font-medium text-sm uppercase tracking-wider">Active Students</h3>
                        <div className="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                            <UserCheck size={20} className="text-white" />
                        </div>
                    </div>
                    <p className="text-4xl font-bold tracking-tight">{activeCount}</p>
                </div>

                <div className="rounded-2xl bg-gradient-to-br from-rose-500 to-pink-600 p-6 text-white shadow-lg relative overflow-hidden">
                    <div className="absolute -right-4 -top-4 opacity-20">
                        <UserX size={100} />
                    </div>
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-rose-100 font-medium text-sm uppercase tracking-wider">Inactive Students</h3>
                        <div className="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                            <UserX size={20} className="text-white" />
                        </div>
                    </div>
                    <p className="text-4xl font-bold tracking-tight">{inactiveCount}</p>
                </div>
            </div>

            {/* Main Students List Section */}
            <div className="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div className="p-6 border-b border-gray-100 flex flex-wrap justify-between items-center gap-4 bg-gray-50/50">
                    <div className="flex items-center space-x-2">
                        <GraduationCap className="text-indigo-600" size={24} />
                        <div>
                            <h2 className="text-lg font-semibold text-gray-800">Students List</h2>
                            <p className="text-xs text-gray-500">View and search enrolled students</p>
                        </div>
                    </div>
                </div>

                {/* Filters */}
                <div className="p-6 border-b border-gray-100 bg-white">
                    <form onSubmit={handleFilter} className="flex flex-wrap gap-4 items-center">
                        <div className="relative flex-1 min-w-[240px]">
                            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" size={18} />
                            <input
                                type="text"
                                placeholder="Search by name, email, phone or code..."
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                className="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"
                            />
                        </div>

                        <div className="w-48">
                            <select
                                value={status}
                                onChange={(e) => setStatus(e.target.value)}
                                className="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"
                            >
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <button
                            type="submit"
                            className="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition-colors"
                        >
                            <Filter size={16} className="mr-1.5" /> Filter
                        </button>

                        {(search || status) && (
                            <button
                                type="button"
                                onClick={handleReset}
                                className="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition-colors"
                            >
                                <RefreshCw size={16} className="mr-1.5" /> Reset
                            </button>
                        )}
                    </form>
                </div>

                {/* Students Table */}
                <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm text-gray-600">
                        <thead className="bg-gray-50 text-xs uppercase text-gray-500 font-semibold border-b border-gray-100">
                            <tr>
                                <th className="px-6 py-4">Student</th>
                                <th className="px-6 py-4">Student Code</th>
                                <th className="px-6 py-4">Mobile / Phone</th>
                                <th className="px-6 py-4">Status</th>
                                <th className="px-6 py-4">Registered Date</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-gray-100">
                            {studentList.length > 0 ? (
                                studentList.map((student: any) => (
                                    <tr key={student.id} className="hover:bg-gray-50/80 transition-colors">
                                        <td className="px-6 py-4">
                                            <div className="flex items-center space-x-3">
                                                <div className="h-10 w-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                                                    {(student.user?.name || 'S').charAt(0).toUpperCase()}
                                                </div>
                                                <div>
                                                    <p className="font-semibold text-gray-900">{student.user?.name || 'N/A'}</p>
                                                    <p className="text-xs text-gray-500">{student.user?.email || 'No email'}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="px-6 py-4 font-mono text-xs text-gray-600">
                                            {student.student_code || '—'}
                                        </td>
                                        <td className="px-6 py-4">
                                            {student.phone || student.user?.mobile || '—'}
                                        </td>
                                        <td className="px-6 py-4">
                                            <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                                                student.status === 'active' 
                                                    ? 'bg-emerald-100 text-emerald-800' 
                                                    : 'bg-rose-100 text-rose-800'
                                            }`}>
                                                {student.status}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 text-xs text-gray-500">
                                            {student.created_at ? new Date(student.created_at).toLocaleDateString() : '—'}
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan={5} className="px-6 py-12 text-center text-gray-500">
                                        <GraduationCap size={48} className="mx-auto text-gray-300 mb-3" />
                                        <p className="font-medium text-gray-600">No students found</p>
                                        <p className="text-xs text-gray-400 mt-1">No students registered yet for this institute.</p>
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </InstituteLayout>
    );
}
