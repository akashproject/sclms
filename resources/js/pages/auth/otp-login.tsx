import { useForm, Head } from '@inertiajs/react';
import React from 'react';

export default function OtpLogin() {
    const { data, setData, post, processing, errors } = useForm({
        mobile: '',
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route('otp.send'));
    };

    return (
        <div className="flex min-h-screen items-center justify-center bg-gray-50">
            <Head title="OTP Login" />
            <div className="w-full max-w-md p-8 bg-white rounded shadow-md">
                <h2 className="text-2xl font-bold text-center mb-6">Institute Login</h2>
                
                <form onSubmit={submit}>
                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700" htmlFor="mobile">
                            Mobile Number
                        </label>
                        <input
                            id="mobile"
                            type="text"
                            name="mobile"
                            value={data.mobile}
                            className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border"
                            onChange={(e) => setData('mobile', e.target.value)}
                        />
                        {errors.mobile && (
                            <div className="text-red-500 text-sm mt-1">{errors.mobile}</div>
                        )}
                    </div>
                    
                    <button
                        type="submit"
                        disabled={processing}
                        className="w-full bg-indigo-600 text-white p-2 rounded hover:bg-indigo-700"
                    >
                        Send OTP
                    </button>
                </form>
            </div>
        </div>
    );
}
