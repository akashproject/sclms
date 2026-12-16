import { useForm, Head } from '@inertiajs/react';
import React from 'react';

import { verify as verifySubmit } from '@/routes/login/otp';

export default function VerifyOtp({ mobile }: { mobile: string }) {
    const { data, setData, post, processing, errors } = useForm({
        mobile: mobile,
        otp: '',
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(verifySubmit().url);
    };

    return (
        <div className="flex min-h-screen items-center justify-center bg-gray-50">
            <Head title="Verify OTP" />
            <div className="w-full max-w-md p-8 bg-white rounded shadow-md">
                <h2 className="text-2xl font-bold text-center mb-6">Verify OTP</h2>
                <p className="text-center text-gray-600 mb-4">OTP sent to {mobile}</p>
                <p className="text-center text-sm text-green-600 mb-4">Hint: Use 123456</p>

                <form onSubmit={submit}>
                    <div className="mb-4">
                        <label className="block text-sm font-medium text-gray-700" htmlFor="otp">
                            OTP Code
                        </label>
                        <input
                            id="otp"
                            type="text"
                            name="otp"
                            value={data.otp}
                            className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border"
                            onChange={(e) => setData('otp', e.target.value)}
                        />
                        {errors.otp && (
                            <div className="text-red-500 text-sm mt-1">{errors.otp}</div>
                        )}
                    </div>
                    
                    <button
                        type="submit"
                        disabled={processing}
                        className="w-full bg-indigo-600 text-white p-2 rounded hover:bg-indigo-700"
                    >
                        Verify & Login
                    </button>
                </form>
            </div>
        </div>
    );
}
