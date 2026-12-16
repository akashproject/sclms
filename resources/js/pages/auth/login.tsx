import { Form, Head, useForm } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasskeyVerify from '@/components/passkey-verify';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import { send } from '@/routes/login/otp';
import { useState } from 'react';

type Props = {
    status?: string;
    canResetPassword: boolean;
};

export default function Login({ status, canResetPassword }: Props) {
    const [loginMethod, setLoginMethod] = useState<'password' | 'otp'>('password');
    
    const otpForm = useForm({
        mobile: ''
    });

    const handleOtpSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        otpForm.post(send().url);
    };

    return (
        <>
            <Head title="Log in" />

            <PasskeyVerify />

            <div className="flex bg-muted/50 p-1 rounded-lg mb-6 w-full max-w-sm mx-auto">
                <button
                    type="button"
                    onClick={() => setLoginMethod('password')}
                    className={`flex-1 py-1.5 text-sm font-medium rounded-md transition-colors ${loginMethod === 'password' ? 'bg-background shadow-sm' : 'text-muted-foreground hover:text-foreground'}`}
                >
                    Password
                </button>
                <button
                    type="button"
                    onClick={() => setLoginMethod('otp')}
                    className={`flex-1 py-1.5 text-sm font-medium rounded-md transition-colors ${loginMethod === 'otp' ? 'bg-background shadow-sm' : 'text-muted-foreground hover:text-foreground'}`}
                >
                    OTP
                </button>
            </div>

            {loginMethod === 'password' ? (
                <Form
                    {...store.form()}
                    resetOnSuccess={['password']}
                    className="flex flex-col gap-6"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-6">
                                <div className="grid gap-2">
                                    <Label htmlFor="mobile">Mobile Number</Label>
                                    <Input
                                        id="mobile"
                                        type="tel"
                                        name="mobile"
                                        required
                                        autoFocus
                                        tabIndex={1}
                                        autoComplete="tel"
                                        placeholder="Enter your mobile number"
                                    />
                                    <InputError message={errors.mobile} />
                                </div>

                                <div className="grid gap-2">
                                    <div className="flex items-center">
                                        <Label htmlFor="password">Password</Label>
                                        {canResetPassword && (
                                            <TextLink
                                                href={request()}
                                                className="ml-auto text-sm"
                                                tabIndex={5}
                                            >
                                                Forgot your password?
                                            </TextLink>
                                        )}
                                    </div>
                                    <PasswordInput
                                        id="password"
                                        name="password"
                                        required
                                        tabIndex={2}
                                        autoComplete="current-password"
                                        placeholder="Password"
                                    />
                                    <InputError message={errors.password} />
                                </div>

                                <div className="flex items-center space-x-3">
                                    <Checkbox
                                        id="remember"
                                        name="remember"
                                        tabIndex={3}
                                    />
                                    <Label htmlFor="remember">Remember me</Label>
                                </div>

                                <Button
                                    type="submit"
                                    className="mt-4 w-full"
                                    tabIndex={4}
                                    disabled={processing}
                                    data-test="login-button"
                                >
                                    {processing && <Spinner />}
                                    Log in with Password
                                </Button>
                            </div>

                            <div className="text-center text-sm text-muted-foreground">
                                Don't have an account?{' '}
                                <TextLink href={register()} tabIndex={5}>
                                    Sign up
                                </TextLink>
                            </div>
                        </>
                    )}
                </Form>
            ) : (
                <form onSubmit={handleOtpSubmit} className="flex flex-col gap-6">
                    <div className="grid gap-6">
                        <div className="grid gap-2">
                            <Label htmlFor="otp-mobile">Mobile Number</Label>
                            <Input
                                id="otp-mobile"
                                type="tel"
                                name="mobile"
                                value={otpForm.data.mobile}
                                onChange={e => otpForm.setData('mobile', e.target.value)}
                                required
                                autoFocus
                                tabIndex={1}
                                autoComplete="tel"
                                placeholder="Enter your mobile number"
                            />
                            <InputError message={otpForm.errors.mobile} />
                        </div>

                        <Button
                            type="submit"
                            className="mt-4 w-full"
                            tabIndex={2}
                            disabled={otpForm.processing}
                        >
                            {otpForm.processing && <Spinner />}
                            Send OTP
                        </Button>
                    </div>
                </form>
            )}

            {status && (
                <div className="mb-4 text-center text-sm font-medium text-green-600">
                    {status}
                </div>
            )}
        </>
    );
}

Login.layout = {
    title: 'Log in to your account',
    description: 'Enter your mobile number to log in',
};
